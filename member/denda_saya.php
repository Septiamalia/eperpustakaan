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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f4f7fe; color: #1f2937; }
        .card-panel {
            background: #ffffff;
            border: none;
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            padding: 24px;
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Denda Saya</h1>
            <p class="text-muted small mb-0">Catatan denda keterlambatan pengembalian buku fisik.</p>
        </div>
        <a href="dashboard.php" class="btn btn-dark btn-sm" style="border-radius: 10px;">Kembali ke Dashboard</a>
    </div>

    <?php if ($totalBelum > 0): ?>
        <div class="alert alert-danger rounded-4 small mb-4">
            Anda memiliki total denda belum lunas sebesar <strong>Rp <?= number_format($totalBelum, 0, ',', '.') ?></strong>. Lunasi pembayaran di loket perpustakaan agar dapat meminjam atau booking buku kembali.
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card-panel text-center">
                <div class="h4 fw-bold text-danger mb-1">Rp <?= number_format($totalBelum, 0, ',', '.') ?></div>
                <div class="small text-muted">Total Belum Lunas</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-panel text-center">
                <div class="h4 fw-bold text-success mb-1">Rp <?= number_format($totalLunas, 0, ',', '.') ?></div>
                <div class="small text-muted">Total Sudah Lunas</div>
            </div>
        </div>
    </div>

    <div class="card-panel">
        <h2 class="h6 fw-bold mb-3">Riwayat Denda</h2>
        <?php if (!empty($dendaList)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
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
                                <td class="small fw-medium"><?= e($row['judul']) ?></td>
                                <td class="small"><?= e($row['tanggal_kembali']) ?></td>
                                <td class="small"><?= e($row['tanggal_dikembalikan_real'] ?: '-') ?></td>
                                <td class="small fw-semibold">Rp <?= number_format((int) $row['denda'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($row['status_denda'] === 'belum'): ?>
                                        <span class="badge bg-danger">Belum Lunas</span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success">Lunas</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted small mb-0">Anda tidak memiliki catatan denda.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
