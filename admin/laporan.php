<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';
include_once 'includes/laporan_helper.php';

cekAdmin('../login.php');

$jenis = $_GET['jenis'] ?? 'peminjaman';
$allowedJenis = ['peminjaman', 'denda', 'populer', 'rating', 'member'];
if (!in_array($jenis, $allowedJenis, true)) {
    $jenis = 'peminjaman';
}

$dari = $_GET['dari'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari)) {
    $dari = date('Y-m-01');
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) {
    $sampai = date('Y-m-d');
}

$laporan = getLaporanData($conn, $jenis, $dari, $sampai);
$exportUrl = 'export_laporan_pdf.php?jenis=' . urlencode($jenis) . '&dari=' . urlencode($dari) . '&sampai=' . urlencode($sampai);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($laporan['title']) ?> - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1"><?= e($laporan['title']) ?></h1>
            <p class="text-muted small mb-0">Periode <?= e($dari) ?> s/d <?= e($sampai) ?></p>
        </div>
        <a href="<?= e($exportUrl) ?>" target="_blank" class="btn btn-primary btn-sm px-3" style="border-radius: 10px;">Export PDF</a>
    </div>

    <div class="admin-card mb-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-medium">Jenis Laporan</label>
                <select name="jenis" class="form-select">
                    <option value="peminjaman" <?= $jenis === 'peminjaman' ? 'selected' : '' ?>>Peminjaman per Periode</option>
                    <option value="denda" <?= $jenis === 'denda' ? 'selected' : '' ?>>Denda Terkumpul &amp; Belum Lunas</option>
                    <option value="populer" <?= $jenis === 'populer' ? 'selected' : '' ?>>Buku Terpopuler</option>
                    <option value="rating" <?= $jenis === 'rating' ? 'selected' : '' ?>>Buku Rating Tertinggi</option>
                    <option value="member" <?= $jenis === 'member' ? 'selected' : '' ?>>Member Paling Aktif</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-medium">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control" value="<?= e($dari) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-medium">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control" value="<?= e($sampai) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100" style="border-radius: 10px;">Tampilkan</button>
            </div>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <?php foreach ($laporan['summary'] as $label => $val): ?>
            <div class="col-md-4">
                <div class="admin-card text-center">
                    <div class="h4 fw-bold text-primary mb-1"><?= e($val) ?></div>
                    <div class="small text-muted"><?= e($label) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <?php foreach ($laporan['columns'] as $col): ?>
                            <th><?= e($col) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($laporan['rows'])): ?>
                        <?php foreach ($laporan['rows'] as $idx => $r): ?>
                            <tr>
                                <td class="small"><?= $idx + 1 ?></td>
                                <?php if ($jenis === 'peminjaman'): ?>
                                    <td class="small fw-medium"><?= e($r['nama_member']) ?></td>
                                    <td class="small"><?= e($r['judul']) ?></td>
                                    <td class="small"><?= e($r['tanggal_pinjam']) ?></td>
                                    <td class="small"><?= e($r['tanggal_kembali']) ?></td>
                                    <td class="small"><?= e(ucfirst($r['status'])) ?></td>
                                <?php elseif ($jenis === 'denda'): ?>
                                    <td class="small fw-medium"><?= e($r['nama_member']) ?></td>
                                    <td class="small"><?= e($r['judul']) ?></td>
                                    <td class="small"><?= e($r['tanggal_kembali']) ?></td>
                                    <td class="small">Rp <?= number_format((int) $r['denda'], 0, ',', '.') ?></td>
                                    <td class="small"><?= e(ucfirst($r['status_denda'])) ?></td>
                                <?php elseif ($jenis === 'populer'): ?>
                                    <td class="small fw-medium"><?= e($r['judul']) ?></td>
                                    <td class="small"><?= e($r['tipe'] === 'ebook' ? 'E-Book' : 'Fisik') ?></td>
                                    <td class="small"><?= e($r['nama_kategori']) ?></td>
                                    <td class="small"><?= (int) $r['total_pinjam'] ?></td>
                                    <td class="small"><?= (int) $r['total_favorit'] ?></td>
                                    <td class="small fw-semibold"><?= (int) $r['skor_populer'] ?></td>
                                <?php elseif ($jenis === 'rating'): ?>
                                    <td class="small fw-medium"><?= e($r['judul']) ?></td>
                                    <td class="small"><?= e($r['tipe'] === 'ebook' ? 'E-Book' : 'Fisik') ?></td>
                                    <td class="small"><?= e($r['nama_kategori']) ?></td>
                                    <td class="small fw-semibold"><?= e($r['rata_rating']) ?></td>
                                    <td class="small"><?= (int) $r['total_ulasan'] ?></td>
                                <?php elseif ($jenis === 'member'): ?>
                                    <td class="small fw-medium"><?= e($r['nama']) ?></td>
                                    <td class="small"><?= e($r['email']) ?></td>
                                    <td class="small"><?= (int) $r['total_pinjam'] ?></td>
                                    <td class="small"><?= (int) $r['total_ulasan'] ?></td>
                                    <td class="small"><?= (int) $r['total_baca'] ?></td>
                                    <td class="small fw-semibold"><?= (int) $r['total_aktivitas'] ?></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= count($laporan['columns']) ?>" class="text-center text-muted small py-4">Tidak ada data untuk laporan ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
