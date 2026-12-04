<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekMember('../login.php');
prosesBookingKedaluwarsa($conn);

$idUser = (int) $_SESSION['id_user'];
$flash = getFlash();

$bookingList = dbFetchAll(
    $conn,
    "SELECT b.*, bk.judul, bk.penulis, bk.cover
     FROM booking b
     JOIN buku bk ON b.id_buku = bk.id_buku
     WHERE b.id_user = ?
     ORDER BY b.id_booking DESC",
    'i',
    [$idUser]
);

$aktifList = [];
$riwayatList = [];

foreach ($bookingList as $row) {
    if (in_array($row['status'], ['menunggu', 'siap'], true)) {
        $aktifList[] = $row;
    } else {
        $riwayatList[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Saya - ePerpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../assets/css/base.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<div class="container page-section">
    <?php include 'includes/navbar.php'; ?>

    <div class="flex-between mb-4">
        <div>
            <h1 style="font-size: 1.4rem;">Booking &amp; Antrian Saya</h1>
            <p class="text-muted text-small">Daftar reservasi buku fisik dan status antrian Anda.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline btn-sm">Kembali</a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <h2 class="mb-3" style="font-size: 1.05rem;">Booking Aktif (<?= count($aktifList) ?>)</h2>
        <?php if (!empty($aktifList)): ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Tanggal Booking</th>
                            <th>Batas Ambil</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($aktifList as $item): ?>
                            <tr>
                                <td>
                                    <div class="flex-row">
                                        <img src="../assets/img/<?= e(trim((string) $item['cover'])) ?>" alt="<?= e($item['judul']) ?>" class="book-thumb" onerror="this.src='../assets/img/default.png'">
                                        <div>
                                            <div class="fw-semibold"><?= e($item['judul']) ?></div>
                                            <div class="text-xs text-muted"><?= e($item['penulis'] ?: '-') ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?= e($item['tanggal_booking']) ?></td>
                                <td><?= $item['status'] === 'siap' ? e($item['batas_ambil']) : '-' ?></td>
                                <td>
                                    <?php if ($item['status'] === 'siap'): ?>
                                        <span class="badge badge-success">Siap Diambil</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Menunggu Antrian</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form action="../api/booking.php" method="POST" onsubmit="return confirm('Batalkan booking ini?')">
                                        <input type="hidden" name="aksi" value="batalkan">
                                        <input type="hidden" name="id_booking" value="<?= (int) $item['id_booking'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-small">Tidak ada booking aktif saat ini.</p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2 class="mb-3" style="font-size: 1.05rem;">Riwayat Booking (<?= count($riwayatList) ?>)</h2>
        <?php if (!empty($riwayatList)): ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tanggal Booking</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayatList as $item): ?>
                            <tr>
                                <td class="fw-medium"><?= e($item['judul']) ?></td>
                                <td><?= e($item['tanggal_booking']) ?></td>
                                <td>
                                    <?php if ($item['status'] === 'diambil'): ?>
                                        <span class="badge badge-navy">Diambil</span>
                                    <?php elseif ($item['status'] === 'hangus'): ?>
                                        <span class="badge badge-danger">Hangus</span>
                                    <?php else: ?>
                                        <span class="badge badge-muted">Dibatalkan</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-small">Belum ada riwayat booking.</p>
        <?php endif; ?>
    </div>
</div>
<script src="../assets/js/app.js"></script>
</body>
</html>
