<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekMember('../login.php');

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect('dashboard.php');
}

$data = dbFetchOne($conn, "SELECT * FROM buku WHERE id_buku = ?", 'i', [$id]);
if (!$data) {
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f4f7fe; color: #1f2937; }
        .topbar {
            background: #ffffff;
            padding: 16px 24px;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }
        .pdf-container {
            background: #ffffff;
            border-radius: 18px;
            padding: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }
        .pdf-frame {
            width: 100%;
            height: 75vh;
            border: none;
            border-radius: 12px;
            background: #f8fafc;
        }
        .card-section {
            background: #ffffff;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h1 class="h5 fw-bold mb-1"><?= e($data['judul']) ?></h1>
            <small class="text-muted">Rating <?= e($rataRating) ?> / 5 (<?= $totalUlasan ?> ulasan)</small>
        </div>
        <div class="d-flex gap-2">
            <?php if ($pdf !== ''): ?>
                <button type="button" onclick="fullscreenPDF()" class="btn btn-outline-primary btn-sm" style="border-radius: 10px;">Layar Penuh</button>
            <?php endif; ?>
            <a href="dashboard.php" class="btn btn-dark btn-sm" style="border-radius: 10px;">Kembali</a>
        </div>
    </div>

    <div class="pdf-container mb-4">
        <?php if ($pdf !== ''): ?>
            <iframe id="pdfViewer" class="pdf-frame" src="../assets/pdf/<?= e($pdf) ?>#page=<?= $halaman ?>"></iframe>
        <?php else: ?>
            <div class="text-center py-5 text-muted">File PDF belum tersedia untuk buku ini.</div>
        <?php endif; ?>
    </div>

    <div class="card-section mb-4">
        <h2 class="h6 fw-bold mb-3">Tulis Ulasan</h2>
        <form action="../api/ulasan.php" method="POST">
            <input type="hidden" name="id_buku" value="<?= $id ?>">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-medium">Rating</label>
                    <select name="rating" class="form-select" required>
                        <option value="5">5 - Sangat Bagus</option>
                        <option value="4">4 - Bagus</option>
                        <option value="3">3 - Cukup</option>
                        <option value="2">2 - Kurang</option>
                        <option value="1">1 - Buruk</option>
                    </select>
                </div>
                <div class="col-md-9">
                    <label class="form-label small fw-medium">Komentar</label>
                    <input type="text" name="komentar" class="form-control" placeholder="Bagikan pendapat Anda tentang buku ini..." required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm mt-3 px-4" style="border-radius: 10px;">Kirim Ulasan</button>
        </form>
    </div>

    <div class="card-section">
        <h2 class="h6 fw-bold mb-3">Ulasan Pembaca (<?= count($ulasanList) ?>)</h2>
        <?php if (!empty($ulasanList)): ?>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($ulasanList as $u): ?>
                    <div class="border-bottom pb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="small"><?= e($u['nama']) ?></strong>
                            <span class="badge bg-light text-dark">Rating <?= (int) $u['rating'] ?>/5</span>
                        </div>
                        <p class="text-muted small mb-0"><?= e($u['komentar']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-muted small mb-0">Belum ada ulasan untuk buku ini.</p>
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
</body>
</html>
