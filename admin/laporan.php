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
        <div>
            <h1 style="font-size: 1.4rem;"><?= e($laporan['title']) ?></h1>
            <p class="text-muted text-small">Periode <?= e($dari) ?> s/d <?= e($sampai) ?></p>
        </div>
        <a href="<?= e($exportUrl) ?>" target="_blank" class="btn btn-primary btn-sm">Export PDF</a>
    </div>

    <div class="card mb-4">
        <form method="GET" class="grid-4" style="align-items: end;">
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Jenis Laporan</label>
                <select name="jenis" class="form-select">
                    <option value="peminjaman" <?= $jenis === 'peminjaman' ? 'selected' : '' ?>>Peminjaman per Periode</option>
                    <option value="denda" <?= $jenis === 'denda' ? 'selected' : '' ?>>Denda Terkumpul &amp; Belum Lunas</option>
                    <option value="populer" <?= $jenis === 'populer' ? 'selected' : '' ?>>Buku Terpopuler</option>
                    <option value="rating" <?= $jenis === 'rating' ? 'selected' : '' ?>>Buku Rating Tertinggi</option>
                    <option value="member" <?= $jenis === 'member' ? 'selected' : '' ?>>Member Paling Aktif</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control" value="<?= e($dari) ?>">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control" value="<?= e($sampai) ?>">
            </div>
            <div>
                <button type="submit" class="btn btn-primary btn-block">Tampilkan</button>
            </div>
        </form>
    </div>

    <div class="grid-3 mb-4">
        <?php foreach ($laporan['summary'] as $label => $val): ?>
            <div class="stats-card">
                <div class="stat-num"><?= e($val) ?></div>
                <div class="stat-label"><?= e($label) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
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
                                <td><?= $idx + 1 ?></td>
                                <?php if ($jenis === 'peminjaman'): ?>
                                    <td class="fw-medium"><?= e($r['nama_member']) ?></td>
                                    <td><?= e($r['judul']) ?></td>
                                    <td><?= e($r['tanggal_pinjam']) ?></td>
                                    <td><?= e($r['tanggal_kembali']) ?></td>
                                    <td><?= e(ucfirst($r['status'])) ?></td>
                                <?php elseif ($jenis === 'denda'): ?>
                                    <td class="fw-medium"><?= e($r['nama_member']) ?></td>
                                    <td><?= e($r['judul']) ?></td>
                                    <td><?= e($r['tanggal_kembali']) ?></td>
                                    <td>Rp <?= number_format((int) $r['denda'], 0, ',', '.') ?></td>
                                    <td><?= e(ucfirst($r['status_denda'])) ?></td>
                                <?php elseif ($jenis === 'populer'): ?>
                                    <td class="fw-medium"><?= e($r['judul']) ?></td>
                                    <td><?= e($r['tipe'] === 'ebook' ? 'E-Book' : 'Fisik') ?></td>
                                    <td><?= e($r['nama_kategori']) ?></td>
                                    <td><?= (int) $r['total_pinjam'] ?></td>
                                    <td><?= (int) $r['total_favorit'] ?></td>
                                    <td class="fw-semibold"><?= (int) $r['skor_populer'] ?></td>
                                <?php elseif ($jenis === 'rating'): ?>
                                    <td class="fw-medium"><?= e($r['judul']) ?></td>
                                    <td><?= e($r['tipe'] === 'ebook' ? 'E-Book' : 'Fisik') ?></td>
                                    <td><?= e($r['nama_kategori']) ?></td>
                                    <td class="fw-semibold"><?= e($r['rata_rating']) ?></td>
                                    <td><?= (int) $r['total_ulasan'] ?></td>
                                <?php elseif ($jenis === 'member'): ?>
                                    <td class="fw-medium"><?= e($r['nama']) ?></td>
                                    <td><?= e($r['email']) ?></td>
                                    <td><?= (int) $r['total_pinjam'] ?></td>
                                    <td><?= (int) $r['total_ulasan'] ?></td>
                                    <td><?= (int) $r['total_baca'] ?></td>
                                    <td class="fw-semibold"><?= (int) $r['total_aktivitas'] ?></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= count($laporan['columns']) ?>" class="text-muted text-small" style="text-align:center; padding: 28px;">Tidak ada data untuk laporan ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
