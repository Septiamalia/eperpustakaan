<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekMember('../login.php');

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect('dashboard.php');
}

$data = dbFetchOne($conn, "SELECT * FROM buku WHERE id_buku = ?", 'i', [$id]);
if (!$data || $data['tipe'] !== 'ebook') {
    redirect('dashboard.php');
}

$pdf = trim((string) $data['file_pdf']);
$idUser = (int) $_SESSION['id_user'];

$progressData = dbFetchOne(
    $conn,
    "SELECT halaman_terakhir FROM riwayat_baca WHERE id_user = ? AND id_buku = ?",
    'ii',
    [$idUser, $id]
);
$halaman = $progressData ? (int) $progressData['halaman_terakhir'] : 1;

$ratingData = dbFetchOne(
    $conn,
    "SELECT AVG(rating) AS rata, COUNT(id_ulasan) AS total FROM ulasan WHERE id_buku = ?",
    'i',
    [$id]
);
$rataRating = $ratingData && $ratingData['rata'] !== null ? round((float) $ratingData['rata'], 1) : 0;
$totalUlasan = (int) ($ratingData['total'] ?? 0);

$ulasanList = dbFetchAll(
    $conn,
    "SELECT u.rating, u.komentar, us.nama
     FROM ulasan u
     JOIN users us ON u.id_user = us.id_user
     WHERE u.id_buku = ?
     ORDER BY u.id_ulasan DESC",
    'i',
    [$id]
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($data['judul']) ?> - ePerpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../assets/css/base.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<div class="container page-section">
    <div class="card flex-between mb-4">
        <div>
            <h1 style="font-size: 1.2rem;"><?= e($data['judul']) ?></h1>
            <div class="text-small text-muted">Rating <?= e($rataRating) ?> / 5 (<?= $totalUlasan ?> ulasan)</div>
        </div>
        <div class="flex-row">
            <?php if ($pdf !== ''): ?>
                <button type="button" onclick="fullscreenPDF()" class="btn btn-outline-navy btn-sm">Layar Penuh</button>
            <?php endif; ?>
            <a href="dashboard.php" class="btn btn-primary btn-sm">Kembali</a>
        </div>
    </div>

    <div class="card mb-4" style="padding: 14px;">
        <?php if ($pdf !== ''): ?>
            <iframe id="pdfViewer" class="pdf-frame" src="../assets/pdf/<?= e($pdf) ?>#page=<?= $halaman ?>"></iframe>
        <?php else: ?>
            <div class="text-muted text-small" style="text-align:center; padding: 48px 0;">File PDF belum tersedia untuk buku ini.</div>
        <?php endif; ?>
    </div>

    <div class="card mb-4">
        <h2 class="mb-3" style="font-size: 1.05rem;">Tulis Ulasan</h2>
        <form action="../api/ulasan.php" method="POST">
            <input type="hidden" name="id_buku" value="<?= $id ?>">
            <div class="grid-2 mb-3">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Rating</label>
                    <select name="rating" class="form-select" required>
                        <option value="5">5 - Sangat Bagus</option>
                        <option value="4">4 - Bagus</option>
                        <option value="3">3 - Cukup</option>
                        <option value="2">2 - Kurang</option>
                        <option value="1">1 - Buruk</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Komentar</label>
                    <input type="text" name="komentar" class="form-control" placeholder="Bagikan pendapat Anda tentang buku ini..." required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Kirim Ulasan</button>
        </form>
    </div>

    <div class="card">
        <h2 class="mb-3" style="font-size: 1.05rem;">Ulasan Pembaca (<?= count($ulasanList) ?>)</h2>
        <?php if (!empty($ulasanList)): ?>
            <?php foreach ($ulasanList as $u): ?>
                <div class="review-item">
                    <div class="flex-between mb-1">
                        <strong class="text-small"><?= e($u['nama']) ?></strong>
                        <span class="badge badge-navy">Rating <?= (int) $u['rating'] ?>/5</span>
                    </div>
                    <p class="text-muted text-small"><?= e($u['komentar']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted text-small">Belum ada ulasan untuk buku ini.</p>
        <?php endif; ?>
    </div>
</div>

<script>
function fullscreenPDF() {
    const iframe = document.getElementById('pdfViewer');
    if (iframe && iframe.requestFullscreen) {
        iframe.requestFullscreen();
    }
}

let halamanSekarang = <?= $halaman ?>;
<?php if ($pdf !== ''): ?>
setInterval(() => {
    halamanSekarang = Math.min(halamanSekarang + 1, 20);
    fetch('../api/progress.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_buku=<?= $id ?>&halaman=' + halamanSekarang
    });
}, 10000);
<?php endif; ?>
</script>
<script src="../assets/js/app.js"></script>
</body>
</html>
