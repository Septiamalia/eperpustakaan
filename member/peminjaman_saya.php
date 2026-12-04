<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekMember('../login.php');

$idUser = (int) $_SESSION['id_user'];
$flash = getFlash();

$pinjamanList = dbFetchAll(
    $conn,
    "SELECT p.*, b.judul, b.penulis, b.cover
     FROM peminjaman p
     JOIN buku b ON p.id_buku = b.id_buku
     WHERE p.id_user = ?
     ORDER BY p.id_peminjaman DESC",
    'i',
    [$idUser]
);

$hariIni = date('Y-m-d');
$aktifList = [];
$riwayatList = [];

foreach ($pinjamanList as $row) {
    if ($row['status'] === 'dipinjam') {
        $isTelat = $hariIni > $row['tanggal_kembali'];
        $hariTelat = $isTelat ? (int) ((strtotime($hariIni) - strtotime($row['tanggal_kembali'])) / 86400) : 0;
        $row['is_telat'] = $isTelat;
        $row['hari_telat'] = $hariTelat;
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
    <title>Peminjaman Saya - ePerpustakaan</title>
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
            <h1 style="font-size: 1.4rem;">Peminjaman Saya</h1>
            <p class="text-muted text-small">Daftar buku fisik yang sedang dipinjam dan riwayat pengembalian.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline btn-sm">Kembali</a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <h2 class="mb-3" style="font-size: 1.05rem;">Pinjaman Aktif (<?= count($aktifList) ?>)</h2>
        <?php if (!empty($aktifList)): ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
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
                                <td><?= e($item['tanggal_pinjam']) ?></td>
                                <td><?= e($item['tanggal_kembali']) ?></td>
                                <td>
                                    <?php if ($item['is_telat']): ?>
                                        <span class="badge badge-danger">Telat <?= (int) $item['hari_telat'] ?> hari</span>
                                    <?php else: ?>
                                        <span class="badge badge-navy">Dipinjam</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="../detail.php?id=<?= (int) $item['id_buku'] ?>" class="btn btn-outline btn-sm">Detail</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-small">Tidak ada peminjaman aktif saat ini.</p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2 class="mb-3" style="font-size: 1.05rem;">Riwayat Pengembalian (<?= count($riwayatList) ?>)</h2>
        <?php if (!empty($riwayatList)): ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Dikembalikan</th>
                            <th>Denda</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayatList as $item): ?>
                            <tr>
                                <td class="fw-medium"><?= e($item['judul']) ?></td>
                                <td><?= e($item['tanggal_pinjam']) ?></td>
                                <td><?= e($item['tanggal_dikembalikan_real'] ?: '-') ?></td>
                                <td>Rp <?= number_format((int) $item['denda'], 0, ',', '.') ?></td>
                                <td><span class="badge badge-success">Dikembalikan</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-small">Belum ada riwayat pengembalian.</p>
        <?php endif; ?>
    </div>
</div>
<script src="../assets/js/app.js"></script>
</body>
</html>
