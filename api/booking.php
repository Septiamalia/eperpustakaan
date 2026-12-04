<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekMember('../login.php');
prosesBookingKedaluwarsa($conn);

$idUser = (int) $_SESSION['id_user'];
$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? 'buat';

if ($aksi === 'batalkan') {
    $idBooking = (int) ($_POST['id_booking'] ?? $_GET['id_booking'] ?? 0);
    if ($idBooking <= 0) {
        redirect('../member/booking_saya.php');
    }

    mysqli_begin_transaction($conn);
    try {
        $booking = dbFetchOne(
            $conn,
            "SELECT id_booking, id_buku, status FROM booking WHERE id_booking = ? AND id_user = ? FOR UPDATE",
            'ii',
            [$idBooking, $idUser]
        );
        if (!$booking || !in_array($booking['status'], ['menunggu', 'siap'], true)) {
            throw new RuntimeException('Booking tidak dapat dibatalkan.');
        }

        dbExecute($conn, "UPDATE booking SET status = 'dibatalkan' WHERE id_booking = ?", 'i', [$idBooking]);

        if ($booking['status'] === 'siap') {
            if (!alokasikanStokKeAntrian($conn, (int) $booking['id_buku'])) {
                dbExecute($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku = ?", 'i', [(int) $booking['id_buku']]);
            }
        }

        mysqli_commit($conn);
        setFlash('success', 'Booking berhasil dibatalkan.');
    } catch (Throwable $e) {
        mysqli_rollback($conn);
        setFlash('danger', $e->getMessage());
    }
    redirect('../member/booking_saya.php');
}

$idBuku = (int) ($_GET['id'] ?? $_POST['id_buku'] ?? 0);
if ($idBuku <= 0) {
    setFlash('danger', 'Buku tidak valid.');
    redirect('../member/dashboard.php');
}

$unpaidFine = dbFetchOne(
    $conn,
    "SELECT COUNT(*) AS total FROM peminjaman WHERE id_user = ? AND denda > 0 AND status_denda = 'belum'",
    'i',
    [$idUser]
);
if ((int) ($unpaidFine['total'] ?? 0) > 0) {
    setFlash('danger', 'Anda memiliki denda yang belum lunas. Lunasi denda terlebih dahulu sebelum melakukan booking.');
    redirect('../detail.php?id=' . $idBuku);
}

$alreadyBorrowed = dbFetchOne(
    $conn,
    "SELECT id_peminjaman FROM peminjaman WHERE id_user = ? AND id_buku = ? AND status = 'dipinjam'",
    'ii',
    [$idUser, $idBuku]
);
if ($alreadyBorrowed) {
    setFlash('warning', 'Anda sedang meminjam buku ini.');
    redirect('../member/peminjaman_saya.php');
}

$alreadyBooked = dbFetchOne(
    $conn,
    "SELECT id_booking FROM booking WHERE id_user = ? AND id_buku = ? AND status IN ('menunggu', 'siap')",
    'ii',
    [$idUser, $idBuku]
);
if ($alreadyBooked) {
    setFlash('warning', 'Anda sudah memiliki booking aktif untuk buku ini.');
    redirect('../member/booking_saya.php');
}

$batasJam = max(1, (int) getPengaturan($conn, 'batas_booking_jam', '24'));
$batasAmbil = date('Y-m-d H:i:s', strtotime("+{$batasJam} hours"));

mysqli_begin_transaction($conn);
try {
    $buku = dbFetchOne($conn, "SELECT id_buku, judul, tipe, stok FROM buku WHERE id_buku = ? FOR UPDATE", 'i', [$idBuku]);
    if (!$buku) {
        throw new RuntimeException('Buku tidak ditemukan.');
    }
    if ($buku['tipe'] !== 'fisik') {
        throw new RuntimeException('Booking hanya berlaku untuk buku fisik.');
    }

    if ((int) $buku['stok'] > 0) {
        dbExecute($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = ?", 'i', [$idBuku]);
        $statusBooking = 'siap';
        $pesan = 'Booking buku "' . $buku['judul'] . '" siap diambil sebelum ' . $batasAmbil . '.';
    } else {
        $statusBooking = 'menunggu';
        $pesan = 'Anda masuk antrian booking untuk buku "' . $buku['judul'] . '". Kami akan memberi notifikasi saat buku tersedia.';
    }

    dbInsert(
        $conn,
        "INSERT INTO booking (id_user, id_buku, batas_ambil, status) VALUES (?, ?, ?, ?)",
        'iiss',
        [$idUser, $idBuku, $batasAmbil, $statusBooking]
    );

    kirimNotifikasi($conn, $idUser, $statusBooking === 'siap' ? 'Booking Siap Diambil' : 'Masuk Antrian Booking', $pesan);

    mysqli_commit($conn);
    setFlash('success', $pesan);
    redirect('../member/booking_saya.php');
} catch (Throwable $e) {
    mysqli_rollback($conn);
    setFlash('danger', $e->getMessage());
    redirect('../detail.php?id=' . $idBuku);
}
