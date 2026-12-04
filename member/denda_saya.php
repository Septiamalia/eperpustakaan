<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekMember('../login.php');

$idUser = (int) $_SESSION['id_user'];

$dendaList = dbFetchAll(
    $conn,
    "SELECT p.id_peminjaman, p.tanggal_pinjam, p.tanggal_kembali, p.tanggal_dikembalikan_real, p.denda, p.status_denda, b.judul
     FROM peminjaman p
     JOIN buku b ON p.id_buku = b.id_buku
     WHERE p.id_user = ? AND p.denda > 0
     ORDER BY p.id_peminjaman DESC",
    'i',
    [$idUser]
);

$totalBelum = 0;
$totalLunas = 0;
foreach ($dendaList as $d) {
    if ($d['status_denda'] === 'belum') {
        $totalBelum += (int) $d['denda'];
    } else {
        $totalLunas += (int) $d['denda'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Denda Saya - ePerpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../assets/css/base.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/public.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<div class="container page-section">
    <?php include 'includes/navbar.php'; ?>

    <div class="flex-between mb-4">
        <div>
            <h1 style="font-size: 1.4rem;">Denda Saya</h1>
            <p class="text-muted text-small">Catatan denda keterlambatan pengembalian buku fisik.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline btn-sm">Kembali</a>
    </div>

    <?php if ($totalBelum > 0): ?>
        <div class="alert alert-danger">
            Anda memiliki total denda belum lunas sebesar <strong>Rp <?= number_format($totalBelum, 0, ',', '.') ?></strong>. Lunasi pembayaran di loket perpustakaan agar dapat meminjam atau booking buku kembali.
        </div>
    <?php endif; ?>

    <div class="grid-2 mb-4">
        <div class="stats-card">
            <div class="stat-num" style="color: var(--danger);">Rp <?= number_format($totalBelum, 0, ',', '.') ?></div>
            <div class="stat-label">Total Belum Lunas</div>
        </div>
        <div class="stats-card">
            <div class="stat-num" style="color: var(--success);">Rp <?= number_format($totalLunas, 0, ',', '.') ?></div>
            <div class="stat-label">Total Sudah Lunas</div>
        </div>
    </div>

    <div class="card">
        <h2 class="mb-3" style="font-size: 1.05rem;">Riwayat Denda</h2>
        <?php if (!empty($dendaList)): ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Jatuh Tempo</th>
                            <th>Dikembalikan</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dendaList as $row): ?>
                            <tr>
                                <td class="fw-medium"><?= e($row['judul']) ?></td>
                                <td><?= e($row['tanggal_kembali']) ?></td>
                                <td><?= e($row['tanggal_dikembalikan_real'] ?: '-') ?></td>
                                <td class="fw-semibold">Rp <?= number_format((int) $row['denda'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($row['status_denda'] === 'belum'): ?>
                                        <span class="badge badge-danger">Belum Lunas</span>
                                    <?php else: ?>
                                        <span class="badge badge-success">Lunas</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-small">Anda tidak memiliki catatan denda.</p>
        <?php endif; ?>
    </div>
</div>
<script src="../assets/js/app.js"></script>
</body>
</html>
