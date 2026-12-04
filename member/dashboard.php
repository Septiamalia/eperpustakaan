<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekMember('../login.php');

$idUser = (int) $_SESSION['id_user'];
$namaUser = $_SESSION['nama'] ?? 'Member';

$trendingBooks = dbFetchAll($conn, "SELECT id_buku, judul, tipe, cover FROM buku ORDER BY RAND() LIMIT 3");

$totalBuku = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM buku")['total'] ?? 0);
$totalFavoritSaya = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM favorit WHERE id_user = ?", 'i', [$idUser])['total'] ?? 0);
$totalUlasanSaya = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM ulasan WHERE id_user = ?", 'i', [$idUser])['total'] ?? 0);

$riwayatBaca = dbFetchAll(
    $conn,
    "SELECT r.id_buku, r.halaman_terakhir, r.progres, b.judul, b.cover
     FROM riwayat_baca r
     JOIN buku b ON r.id_buku = b.id_buku
     WHERE r.id_user = ? AND b.tipe = 'ebook'
     ORDER BY r.updated_at DESC
     LIMIT 4",
    'i',
    [$idUser]
);

$kategoriList = dbFetchAll($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
?>
<!DOCTYPE html>
<html lang="id">
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Member - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f4f7fe; color: #1f2937; }
        .navbar-custom {
            background: #ffffff;
            padding: 16px 24px;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }
        .logo { font-size: 22px; font-weight: 700; color: #4e73df; text-decoration: none; }
        .hero {
            background: linear-gradient(135deg, #4e73df, #6c63ff);
            border-radius: 22px;
            padding: 36px;
            color: #ffffff;
        }
        .stats-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }
        .stats-card h3 { font-weight: 700; color: #4e73df; margin-bottom: 4px; }
        .card-book {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            transition: transform 0.2s ease;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            background: #ffffff;
            height: 100%;
        }
        .card-book:hover { transform: translateY(-4px); }
        .card-book img {
            height: 200px;
            width: 100%;
            object-fit: contain;
            background: #f8fafc;
            padding: 10px;
        }
        .book-title {
            font-size: 14px;
            font-weight: 600;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 40px;
        }
        .progress { height: 8px; border-radius: 10px; }
        .progress-bar { background: #4e73df; }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Member - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f4f7fe; color: #1f2937; }
        .navbar-custom {
            background: #ffffff;
            padding: 16px 24px;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }
        .logo { font-size: 22px; font-weight: 700; color: #4e73df; text-decoration: none; }
        .hero {
            background: linear-gradient(135deg, #4e73df, #6c63ff);
            border-radius: 22px;
            padding: 36px;
            color: #ffffff;
        }
        .stats-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }
        .stats-card h3 { font-weight: 700; color: #4e73df; margin-bottom: 4px; }
        .card-book {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            transition: transform 0.2s ease;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            background: #ffffff;
            height: 100%;
        }
        .card-book:hover { transform: translateY(-4px); }
        .card-book img {
            height: 200px;
            width: 100%;
            object-fit: contain;
            background: #f8fafc;
            padding: 10px;
        }
        .book-title {
            font-size: 14px;
            font-weight: 600;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 40px;
        }
        .progress { height: 8px; border-radius: 10px; }
        .progress-bar { background: #4e73df; }
    </style>
</head>
<body>
<div class="container py-4">
    <nav class="navbar-custom d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <a href="../index.php" class="logo">ePerpustakaan</a>
            <div class="small text-muted">Halo, <strong><?= e($namaUser) ?></strong></div>
        </div>
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <input type="text" id="search" class="form-control form-control-sm" style="width: 240px; border-radius: 10px; padding: 8px 12px;" placeholder="Cari judul buku...">
            <a href="favorit.php" class="btn btn-outline-dark btn-sm" style="border-radius: 10px;">Favorit Saya</a>
            <a href="ulasan_saya.php" class="btn btn-outline-primary btn-sm" style="border-radius: 10px;">Ulasan Saya</a>
            <a href="../logout.php" class="btn btn-danger btn-sm" style="border-radius: 10px;">Logout</a>
        </div>
    </nav>

    <?php if (!empty($trendingBooks)): ?>
    <div id="carouselExample" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php foreach ($trendingBooks as $idx => $t): ?>
            <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                <div class="hero">
                    <div class="row align-items-center g-4">
                        <div class="col-md-8">
                            <span class="badge bg-light text-primary mb-2"><?= $t['tipe'] === 'ebook' ? 'E-Book Pilihan' : 'Buku Fisik Pilihan' ?></span>
                            <h2 class="fw-bold mb-2"><?= e($t['judul']) ?></h2>
                            <p class="opacity-90 mb-3">Lanjutkan membaca atau jelajahi koleksi terbaru hari ini.</p>
                            <?php if ($t['tipe'] === 'ebook'): ?>
                                <a href="baca.php?id=<?= (int) $t['id_buku'] ?>" class="btn btn-light fw-semibold px-4" style="border-radius: 10px; color: #4e73df;">Baca Online</a>
                            <?php else: ?>
                                <a href="../api/pinjam.php?id=<?= (int) $t['id_buku'] ?>" class="btn btn-light fw-semibold px-4" style="border-radius: 10px; color: #4e73df;">Pinjam Buku</a>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4 text-center">
                            <img src="../assets/img/<?= e(trim((string) $t['cover'])) ?>" alt="<?= e($t['judul']) ?>" style="height: 180px; border-radius: 12px; object-fit: cover;" onerror="this.src='../assets/img/default.png'">
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stats-card">
                <h3><?= $totalBuku ?></h3>
                <p class="text-muted small mb-0">Total Koleksi Buku</p>
                <h3><?= $totalBuku ?></h3>
                <p class="text-muted small mb-0">Total Koleksi Buku</p>
            </div>
        </div>
        <div class="col-md-4">
        <div class="col-md-4">
            <div class="stats-card">
                <h3><?= $totalFavoritSaya ?></h3>
                <p class="text-muted small mb-0">Favorit Saya</p>
                <h3><?= $totalFavoritSaya ?></h3>
                <p class="text-muted small mb-0">Favorit Saya</p>
            </div>
        </div>
        <div class="col-md-4">
        <div class="col-md-4">
            <div class="stats-card">
                <h3><?= $totalUlasanSaya ?></h3>
                <p class="text-muted small mb-0">Ulasan Saya</p>
                <h3><?= $totalUlasanSaya ?></h3>
                <p class="text-muted small mb-0">Ulasan Saya</p>
            </div>
        </div>
    </div>

    <?php if (!empty($riwayatBaca)): ?>
    <h3 class="h5 fw-bold mb-3">Lanjutkan Membaca</h3>
    <div class="row g-3 mb-5">
        <?php foreach ($riwayatBaca as $l): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card card-book">
                    <img src="../assets/img/<?= e(trim((string) $l['cover'])) ?>" alt="<?= e($l['judul']) ?>" onerror="this.src='../assets/img/default.png'">
                    <div class="card-body d-flex flex-column p-3">
                        <div class="book-title mb-2"><?= e($l['judul']) ?></div>
                        <div class="progress mb-2">
                            <div class="progress-bar" style="width: <?= (int) $l['progres'] ?>%;"></div>
                        </div>
                        <small class="text-muted mb-3">Progres <?= (int) $l['progres'] ?>%</small>
                        <a href="baca.php?id=<?= (int) $l['id_buku'] ?>" class="btn btn-primary btn-sm mt-auto" style="border-radius: 10px;">Lanjutkan</a>
                    </div>
    <?php if (!empty($riwayatBaca)): ?>
    <h3 class="h5 fw-bold mb-3">Lanjutkan Membaca</h3>
    <div class="row g-3 mb-5">
        <?php foreach ($riwayatBaca as $l): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card card-book">
                    <img src="../assets/img/<?= e(trim((string) $l['cover'])) ?>" alt="<?= e($l['judul']) ?>" onerror="this.src='../assets/img/default.png'">
                    <div class="card-body d-flex flex-column p-3">
                        <div class="book-title mb-2"><?= e($l['judul']) ?></div>
                        <div class="progress mb-2">
                            <div class="progress-bar" style="width: <?= (int) $l['progres'] ?>%;"></div>
                        </div>
                        <small class="text-muted mb-3">Progres <?= (int) $l['progres'] ?>%</small>
                        <a href="baca.php?id=<?= (int) $l['id_buku'] ?>" class="btn btn-primary btn-sm mt-auto" style="border-radius: 10px;">Lanjutkan</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <div id="hasil-search">
        <?php foreach ($kategoriList as $kat): ?>
            <?php
            $bukuKat = dbFetchAll(
                $conn,
                "SELECT b.*, ROUND(AVG(u.rating), 1) AS rata_rating
                 FROM buku b
                 LEFT JOIN ulasan u ON b.id_buku = u.id_buku
                 WHERE b.id_kategori = ?
                 GROUP BY b.id_buku
                 ORDER BY b.id_buku DESC",
                'i',
                [(int) $kat['id_kategori']]
            );
            if (empty($bukuKat)) {
                continue;
            }
            ?>
            <h3 class="h5 fw-bold mt-4 mb-3"><?= e($kat['nama_kategori']) ?></h3>
            <div class="row g-3">
                <?php foreach ($bukuKat as $b): ?>
                    <?php $isEbook = $b['tipe'] === 'ebook'; ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card card-book">
                            <img src="../assets/img/<?= e(trim((string) $b['cover'])) ?>" alt="<?= e($b['judul']) ?>" onerror="this.src='../assets/img/default.png'">
                            <div class="card-body d-flex flex-column p-3">
                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                    <span class="badge <?= $isEbook ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success' ?>">
                                        <?= $isEbook ? 'E-Book' : 'Fisik' ?>
                                    </span>
                                    <small class="text-muted">Rating <?= $b['rata_rating'] !== null ? e($b['rata_rating']) : '0.0' ?></small>
                                </div>
                                <div class="book-title mb-1"><?= e($b['judul']) ?></div>
                                <small class="text-muted mb-3">
                                    <?= e($b['penulis'] ?: 'Anonim') ?> &bull;
                                    <?= $isEbook ? 'Unlimited' : ((int) $b['stok'] > 0 ? 'Stok ' . (int) $b['stok'] : 'Stok Habis') ?>
                                </small>
                                <div class="mt-auto d-flex gap-2">
                                    <?php if ($isEbook): ?>
                                        <a href="baca.php?id=<?= (int) $b['id_buku'] ?>" class="btn btn-primary btn-sm flex-fill" style="border-radius: 10px;">Baca</a>
                                    <?php elseif ((int) $b['stok'] > 0): ?>
                                        <a href="../api/pinjam.php?id=<?= (int) $b['id_buku'] ?>" class="btn btn-success btn-sm flex-fill" style="border-radius: 10px;">Pinjam</a>
                                    <?php else: ?>
                                        <button type="button" onclick="alert('Stok fisik sedang habis. Fitur booking tersedia pada pembaruan berikutnya.')" class="btn btn-warning btn-sm flex-fill text-dark" style="border-radius: 10px;">Booking</button>
                                    <?php endif; ?>
                                    <button type="button" onclick="favorit(<?= (int) $b['id_buku'] ?>)" class="btn btn-outline-secondary btn-sm" style="border-radius: 10px;">Favorit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function favorit(idBuku) {
    fetch('../api/favorit.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_buku=' + encodeURIComponent(idBuku)
function favorit(idBuku) {
    fetch('../api/favorit.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_buku=' + encodeURIComponent(idBuku)
    })
    .then(response => response.text())
    .then(data => alert(data));
    .then(data => alert(data));
}

const hasilSearch = document.getElementById('hasil-search');
const isiAwal = hasilSearch.innerHTML;
const hasilSearch = document.getElementById('hasil-search');
const isiAwal = hasilSearch.innerHTML;

document.getElementById('search').addEventListener('keyup', function () {
    const keyword = this.value.trim();
    if (keyword === '') {
        hasilSearch.innerHTML = isiAwal;
document.getElementById('search').addEventListener('keyup', function () {
    const keyword = this.value.trim();
    if (keyword === '') {
        hasilSearch.innerHTML = isiAwal;
        return;
    }
    fetch('../api/search.php?keyword=' + encodeURIComponent(keyword))
        .then(response => response.text())
        .then(data => {
            hasilSearch.innerHTML = data;
        });
    fetch('../api/search.php?keyword=' + encodeURIComponent(keyword))
        .then(response => response.text())
        .then(data => {
            hasilSearch.innerHTML = data;
        });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

