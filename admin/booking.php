<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekAdmin('../login.php');
prosesBookingKedaluwarsa($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['diambil'])) {
    $idBooking = (int) ($_POST['id_booking'] ?? 0);
    if ($idBooking > 0) {
        $lamaPinjam = max(1, (int) getPengaturan($conn, 'lama_pinjam', '7'));
        $tanggalPinjam = date('Y-m-d');
        $tanggalKembali = date('Y-m-d', strtotime("+{$lamaPinjam} days"));

        mysqli_begin_transaction($conn);
        try {
            $booking = dbFetchOne(
                $conn,
                "SELECT b.id_booking, b.id_user, b.id_buku, b.status, bk.judul
                 FROM booking b
                 JOIN buku bk ON b.id_buku = bk.id_buku
                 WHERE b.id_booking = ? FOR UPDATE",
                'i',
                [$idBooking]
            );

            if (!$booking || $booking['status'] !== 'siap') {
                throw new RuntimeException('Booking tidak valid atau belum siap diambil.');
            }

            dbExecute($conn, "UPDATE booking SET status = 'diambil' WHERE id_booking = ?", 'i', [$idBooking]);
            dbInsert(
                $conn,
                "INSERT INTO peminjaman (id_user, id_buku, tanggal_pinjam, tanggal_kembali, status) VALUES (?, ?, ?, ?, 'dipinjam')",
                'iiss',
                [(int) $booking['id_user'], (int) $booking['id_buku'], $tanggalPinjam, $tanggalKembali]
            );

            kirimNotifikasi(
                $conn,
                (int) $booking['id_user'],
                'Booking Diambil',
                'Buku "' . $booking['judul'] . '" telah diambil dan tercatat sebagai peminjaman aktif hingga ' . $tanggalKembali . '.'
            );

            mysqli_commit($conn);
            setFlash('success', 'Booking ditandai diambil dan peminjaman aktif berhasil dibuat.');
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            setFlash('danger', $e->getMessage());
        }
    }
    redirect('booking.php');
}

$filter = $_GET['filter'] ?? 'all';
$flash = getFlash();

$rows = dbFetchAll(
    $conn,
    "SELECT b.*, u.nama AS nama_member, u.email, bk.judul
     FROM booking b
     JOIN users u ON b.id_user = u.id_user
     JOIN buku bk ON b.id_buku = bk.id_buku
     ORDER BY b.id_booking DESC"
);

$filteredRows = [];
foreach ($rows as $r) {
    if ($filter !== 'all' && $r['status'] !== $filter) {
        continue;
    }
    $filteredRows[] = $r;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Booking - ePerpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../assets/css/base.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/public.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="flex-between mb-4">
        <h1 style="font-size: 1.4rem;">Manajemen Booking</h1>
        <div class="filter-bar" style="margin-bottom:0;">
            <a href="booking.php?filter=all" class="filter-pill <?= $filter === 'all' ? 'active' : '' ?>">Semua</a>
            <a href="booking.php?filter=siap" class="filter-pill <?= $filter === 'siap' ? 'active' : '' ?>">Siap</a>
            <a href="booking.php?filter=menunggu" class="filter-pill <?= $filter === 'menunggu' ? 'active' : '' ?>">Menunggu</a>
            <a href="booking.php?filter=diambil" class="filter-pill <?= $filter === 'diambil' ? 'active' : '' ?>">Diambil</a>
            <a href="booking.php?filter=hangus" class="filter-pill <?= $filter === 'hangus' ? 'active' : '' ?>">Hangus</a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Member</th>
                        <th>Buku</th>
                        <th>Tanggal Booking</th>
                        <th>Batas Ambil</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($filteredRows)): ?>
                        <?php foreach ($filteredRows as $idx => $row): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td>
                                    <div class="fw-medium"><?= e($row['nama_member']) ?></div>
                                    <div class="text-xs text-muted"><?= e($row['email']) ?></div>
                                </td>
                                <td><?= e($row['judul']) ?></td>
                                <td><?= e($row['tanggal_booking']) ?></td>
                                <td><?= $row['status'] === 'siap' ? e($row['batas_ambil']) : '-' ?></td>
                                <td>
                                    <?php if ($row['status'] === 'siap'): ?>
                                        <span class="badge badge-success">Siap</span>
                                    <?php elseif ($row['status'] === 'menunggu'): ?>
                                        <span class="badge badge-warning">Menunggu</span>
                                    <?php elseif ($row['status'] === 'diambil'): ?>
                                        <span class="badge badge-navy">Diambil</span>
                                    <?php elseif ($row['status'] === 'hangus'): ?>
                                        <span class="badge badge-danger">Hangus</span>
                                    <?php else: ?>
                                        <span class="badge badge-muted">Dibatalkan</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'siap'): ?>
                                        <form method="POST" onsubmit="return confirm('Tandai booking ini sudah diambil member?')">
                                            <input type="hidden" name="id_booking" value="<?= (int) $row['id_booking'] ?>">
                                            <button type="submit" name="diambil" class="btn btn-primary btn-sm">Tandai Diambil</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted text-small">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-muted text-small" style="text-align:center; padding: 28px;">Belum ada data booking.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
