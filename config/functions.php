<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header("Location: " . $url);
    exit;
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function dbPrepareAndExecute(mysqli $conn, string $sql, string $types = '', array $params = []): mysqli_stmt
{
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        throw new RuntimeException('Prepare failed: ' . mysqli_error($conn));
    }

    if ($types !== '' && !empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    if (!mysqli_stmt_execute($stmt)) {
        $err = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        throw new RuntimeException('Execute failed: ' . $err);
    }

    return $stmt;
}

function dbFetchAll(mysqli $conn, string $sql, string $types = '', array $params = []): array
{
    $stmt = dbPrepareAndExecute($conn, $sql, $types, $params);
    $result = mysqli_stmt_get_result($stmt);
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        mysqli_free_result($result);
    }
    mysqli_stmt_close($stmt);
    return $rows;
}

function dbFetchOne(mysqli $conn, string $sql, string $types = '', array $params = []): ?array
{
    $rows = dbFetchAll($conn, $sql, $types, $params);
    return $rows[0] ?? null;
}

function dbExecute(mysqli $conn, string $sql, string $types = '', array $params = []): int
{
    $stmt = dbPrepareAndExecute($conn, $sql, $types, $params);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $affected;
}

function dbInsert(mysqli $conn, string $sql, string $types = '', array $params = []): int
{
    $stmt = dbPrepareAndExecute($conn, $sql, $types, $params);
    $insertId = (int) mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    return $insertId;
}

function sendNoCacheHeaders(): void
{
    if (!headers_sent()) {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Cache-Control: post-check=0, pre-check=0', false);
        header('Pragma: no-cache');
        header('Expires: Sat, 01 Jan 2000 00:00:00 GMT');
    }
}

function cekLogin(string $loginUrl = '../login.php'): void
{
    sendNoCacheHeaders();
    if (!isset($_SESSION['id_user']) || !isset($_SESSION['role'])) {
        redirect($loginUrl);
    }
}

function cekMember(string $loginUrl = '../login.php'): void
{
    cekLogin($loginUrl);
    if ($_SESSION['role'] !== 'member' && $_SESSION['role'] !== 'admin') {
        redirect($loginUrl);
    }
}

function cekAdmin(string $loginUrl = '../login.php'): void
{
    cekLogin($loginUrl);
    if ($_SESSION['role'] !== 'admin') {
        redirect($loginUrl);
    }
}

function getPengaturan(mysqli $conn, string $kunci, string $default = ''): string
{
    $check = mysqli_query($conn, "SHOW TABLES LIKE 'pengaturan'");
    if (!$check || mysqli_num_rows($check) === 0) {
        return $default;
    }
    $row = dbFetchOne($conn, "SELECT nilai FROM pengaturan WHERE kunci = ?", 's', [$kunci]);
    return $row ? (string) $row['nilai'] : $default;
}

function isPasswordHashed(string $hash): bool
{
    $info = password_get_info($hash);
    return !empty($info['algo']);
}

function kirimNotifikasi(mysqli $conn, int $idUser, string $judul, string $pesan): void
{
    $check = mysqli_query($conn, "SHOW TABLES LIKE 'notifikasi'");
    if (!$check || mysqli_num_rows($check) === 0) {
        return;
    }
    dbInsert(
        $conn,
        "INSERT INTO notifikasi (id_user, judul, pesan, dibaca) VALUES (?, ?, ?, 0)",
        'iss',
        [$idUser, $judul, $pesan]
    );
}

function alokasikanStokKeAntrian(mysqli $conn, int $idBuku): bool
{
    $nextQueue = dbFetchOne(
        $conn,
        "SELECT b.id_booking, b.id_user, bk.judul
         FROM booking b
         JOIN buku bk ON b.id_buku = bk.id_buku
         WHERE b.id_buku = ? AND b.status = 'menunggu'
         ORDER BY b.tanggal_booking ASC, b.id_booking ASC
         LIMIT 1 FOR UPDATE",
        'i',
        [$idBuku]
    );

    if (!$nextQueue) {
        return false;
    }

    $batasJam = max(1, (int) getPengaturan($conn, 'batas_booking_jam', '24'));
    $batasAmbil = date('Y-m-d H:i:s', strtotime("+{$batasJam} hours"));

    dbExecute(
        $conn,
        "UPDATE booking SET status = 'siap', batas_ambil = ? WHERE id_booking = ?",
        'si',
        [$batasAmbil, (int) $nextQueue['id_booking']]
    );

    kirimNotifikasi(
        $conn,
        (int) $nextQueue['id_user'],
        'Booking Siap Diambil',
        'Buku "' . $nextQueue['judul'] . '" sudah tersedia untuk antrian Anda. Silakan ambil sebelum ' . $batasAmbil . '.'
    );

    return true;
}

function prosesBookingKedaluwarsa(mysqli $conn): void
{
    $check = mysqli_query($conn, "SHOW TABLES LIKE 'booking'");
    if (!$check || mysqli_num_rows($check) === 0) {
        return;
    }

    $expiredList = dbFetchAll(
        $conn,
        "SELECT b.id_booking, b.id_user, b.id_buku, bk.judul
         FROM booking b
         JOIN buku bk ON b.id_buku = bk.id_buku
         WHERE b.status = 'siap' AND b.batas_ambil < NOW()"
    );

    foreach ($expiredList as $exp) {
        mysqli_begin_transaction($conn);
        try {
            $locked = dbFetchOne(
                $conn,
                "SELECT id_booking, status FROM booking WHERE id_booking = ? FOR UPDATE",
                'i',
                [(int) $exp['id_booking']]
            );
            if (!$locked || $locked['status'] !== 'siap') {
                mysqli_commit($conn);
                continue;
            }

            dbExecute(
                $conn,
                "UPDATE booking SET status = 'hangus' WHERE id_booking = ?",
                'i',
                [(int) $exp['id_booking']]
            );

            kirimNotifikasi(
                $conn,
                (int) $exp['id_user'],
                'Booking Hangus',
                'Batas waktu pengambilan booking buku "' . $exp['judul'] . '" telah berakhir sehingga booking hangus.'
            );

            if (!alokasikanStokKeAntrian($conn, (int) $exp['id_buku'])) {
                dbExecute($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku = ?", 'i', [(int) $exp['id_buku']]);
            }

            mysqli_commit($conn);
        } catch (Throwable $e) {
            mysqli_rollback($conn);
        }
    }
}

function hitungNotifikasiBelumDibaca(mysqli $conn, int $idUser): int
{
    $check = mysqli_query($conn, "SHOW TABLES LIKE 'notifikasi'");
    if (!$check || mysqli_num_rows($check) === 0) {
        return 0;
    }
    $row = dbFetchOne($conn, "SELECT COUNT(*) AS total FROM notifikasi WHERE id_user = ? AND dibaca = 0", 'i', [$idUser]);
    return (int) ($row['total'] ?? 0);
}

function cekPengingatJatuhTempo(mysqli $conn, int $idUser): void
{
    $check = mysqli_query($conn, "SHOW TABLES LIKE 'notifikasi'");
    if (!$check || mysqli_num_rows($check) === 0) {
        return;
    }

    $pinjaman = dbFetchAll(
        $conn,
        "SELECT p.id_peminjaman, p.tanggal_kembali, b.judul,
                DATEDIFF(p.tanggal_kembali, CURDATE()) AS sisa_hari
         FROM peminjaman p
         JOIN buku b ON p.id_buku = b.id_buku
         WHERE p.id_user = ? AND p.status = 'dipinjam'",
        'i',
        [$idUser]
    );

    foreach ($pinjaman as $p) {
        $sisaHari = (int) $p['sisa_hari'];
        $judulNotif = '';
        $pesan = '';

        if ($sisaHari >= 0 && $sisaHari <= 3) {
            $judulNotif = 'Pengingat Jatuh Tempo';
            $pesan = 'Buku "' . $p['judul'] . '" akan jatuh tempo pada ' . $p['tanggal_kembali'] . ' (' . $sisaHari . ' hari lagi).';
        } elseif ($sisaHari < 0) {
            $hariTelat = abs($sisaHari);
            $judulNotif = 'Peringatan Keterlambatan';
            $pesan = 'Buku "' . $p['judul'] . '" telah melewati jatuh tempo (' . $p['tanggal_kembali'] . ') selama ' . $hariTelat . ' hari.';
        }

        if ($judulNotif !== '') {
            $sudahAda = dbFetchOne(
                $conn,
                "SELECT id_notifikasi FROM notifikasi WHERE id_user = ? AND judul = ? AND pesan = ? AND DATE(created_at) = CURDATE()",
                'iss',
                [$idUser, $judulNotif, $pesan]
            );
            if (!$sudahAda) {
                kirimNotifikasi($conn, $idUser, $judulNotif, $pesan);
            }
        }
    }
}
