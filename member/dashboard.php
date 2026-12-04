<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekMember('../login.php');
prosesBookingKedaluwarsa($conn);

$idUser = (int) $_SESSION['id_user'];
$namaUser = $_SESSION['nama'] ?? 'Member';
cekPengingatJatuhTempo($conn, $idUser);

$featuredBook = dbFetchOne($conn, "SELECT id_buku, judul, tipe, cover, penulis FROM buku ORDER BY RAND() LIMIT 1");

$totalBuku = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM buku")['total'] ?? 0);
$totalFavoritSaya = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM favorit WHERE id_user = ?", 'i', [$idUser])['total'] ?? 0);
$totalUlasanSaya = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM ulasan WHERE id_user = ?", 'i', [$idUser])['total'] ?? 0);
$telatCount = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE id_user = ? AND status = 'dipinjam' AND tanggal_kembali < CURDATE()", 'i', [$idUser])['total'] ?? 0);
$dendaBelum = (int) (dbFetchOne($conn, "SELECT COALESCE(SUM(denda), 0) AS total FROM peminjaman WHERE id_user = ? AND status_denda = 'belum' AND denda > 0", 'i', [$idUser])['total'] ?? 0);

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
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Member - ePerpustakaan</title>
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

    <?php if ($telatCount > 0 || $dendaBelum > 0): ?>
        <div class="alert alert-danger flex-between">
            <div>
                <?php if ($telatCount > 0): ?>
                    Anda memiliki <strong><?= $telatCount ?> pinjaman</strong> yang melewati tanggal jatuh tempo.
                <?php endif; ?>
                <?php if ($dendaBelum > 0): ?>
                    Total denda belum lunas: <strong>Rp <?= number_format($dendaBelum, 0, ',', '.') ?></strong>.
                <?php endif; ?>
            </div>
            <a href="<?= $dendaBelum > 0 ? 'denda_saya.php' : 'peminjaman_saya.php' ?>" class="btn btn-danger btn-sm">Periksa Sekarang</a>
        </div>
    <?php endif; ?>

    <?php if ($featuredBook): ?>
        <section class="hero">
            <div class="hero-grid">
                <div>
                    <span class="badge badge-navy mb-2"><?= $featuredBook['tipe'] === 'ebook' ? 'E-Book Pilihan' : 'Buku Fisik Pilihan' ?></span>
                    <h1><?= e($featuredBook['judul']) ?></h1>
                    <p>Oleh <?= e($featuredBook['penulis'] ?: 'Tim Redaksi') ?>. Lanjutkan membaca atau jelajahi koleksi terbaru hari ini.</p>
                    <a href="../detail.php?id=<?= (int) $featuredBook['id_buku'] ?>" class="btn btn-light">Lihat Detail</a>
                </div>
                <div class="featured-box">
                    <img src="../assets/img/<?= e(trim((string) $featuredBook['cover'])) ?>" alt="<?= e($featuredBook['judul']) ?>" onerror="this.src='../assets/img/default.png'">
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="grid-3 mb-4">
        <div class="stats-card">
            <div class="stat-num"><?= $totalBuku ?></div>
            <div class="stat-label">Total Koleksi Buku</div>
        </div>
        <div class="stats-card">
            <div class="stat-num"><?= $totalFavoritSaya ?></div>
            <div class="stat-label">Favorit Saya</div>
        </div>
        <div class="stats-card">
            <div class="stat-num"><?= $totalUlasanSaya ?></div>
            <div class="stat-label">Ulasan Saya</div>
        </div>
    </section>

    <?php if (!empty($riwayatBaca)): ?>
        <section class="mb-4">
            <h2 class="mb-3" style="font-size: 1.15rem;">Lanjutkan Membaca</h2>
            <div class="book-grid">
                <?php foreach ($riwayatBaca as $l): ?>
                    <article class="book-card">
                        <img class="book-card-img" src="../assets/img/<?= e(trim((string) $l['cover'])) ?>" alt="<?= e($l['judul']) ?>" onerror="this.src='../assets/img/default.png'">
                        <div class="book-card-body">
                            <div class="book-card-title mb-2"><?= e($l['judul']) ?></div>
                            <div class="progress-track mb-2">
                                <div class="progress-fill" style="width: <?= (int) $l['progres'] ?>%;"></div>
                            </div>
                            <div class="text-xs text-muted mb-3">Progres <?= (int) $l['progres'] ?>%</div>
                            <a href="baca.php?id=<?= (int) $l['id_buku'] ?>" class="btn btn-primary btn-sm btn-block" style="margin-top: auto;">Lanjutkan</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <div class="flex-between mb-3">
        <h2 style="font-size: 1.15rem;">Jelajahi Koleksi</h2>
        <div class="search-inline">
            <input type="text" id="search" class="form-control" placeholder="Cari judul atau penulis...">
        </div>
    </div>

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
            <h3 class="mt-4 mb-3" style="font-size: 1.05rem;"><?= e($kat['nama_kategori']) ?></h3>
            <div class="book-grid">
                <?php foreach ($bukuKat as $b): ?>
                    <?php $isEbook = $b['tipe'] === 'ebook'; ?>
                    <article class="book-card">
                        <img class="book-card-img" src="../assets/img/<?= e(trim((string) $b['cover'])) ?>" alt="<?= e($b['judul']) ?>" onerror="this.src='../assets/img/default.png'">
                        <div class="book-card-body">
                            <div class="flex-between mb-2">
                                <span class="badge <?= $isEbook ? 'badge-info' : 'badge-success' ?>">
                                    <?= $isEbook ? 'E-Book' : 'Fisik' ?>
                                </span>
                                <span class="text-xs text-muted">Rating <?= $b['rata_rating'] !== null ? e($b['rata_rating']) : '0.0' ?></span>
                            </div>
                            <div class="book-card-title"><?= e($b['judul']) ?></div>
                            <div class="text-xs text-muted mb-3">
                                <?= e($b['penulis'] ?: 'Anonim') ?> &bull;
                                <?= $isEbook ? 'Unlimited' : ((int) $b['stok'] > 0 ? 'Stok ' . (int) $b['stok'] : 'Stok Habis') ?>
                            </div>
                            <div class="book-card-actions">
                                <a href="../detail.php?id=<?= (int) $b['id_buku'] ?>" class="btn btn-outline btn-sm">Detail</a>
                                <?php if ($isEbook): ?>
                                    <a href="baca.php?id=<?= (int) $b['id_buku'] ?>" class="btn btn-primary btn-sm">Baca</a>
                                <?php elseif ((int) $b['stok'] > 0): ?>
                                    <a href="../api/pinjam.php?id=<?= (int) $b['id_buku'] ?>" class="btn btn-success btn-sm">Pinjam</a>
                                <?php else: ?>
                                    <a href="../api/booking.php?aksi=buat&id=<?= (int) $b['id_buku'] ?>" class="btn btn-warning btn-sm">Booking</a>
                                <?php endif; ?>
                                <button type="button" onclick="favorit(<?= (int) $b['id_buku'] ?>)" class="btn btn-outline btn-sm">Favorit</button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="../assets/js/app.js"></script>
<script>
function favorit(idBuku) {
    fetch('../api/favorit.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_buku=' + encodeURIComponent(idBuku)
    })
    .then(response => response.text())
    .then(data => alert(data));
}

const hasilSearch = document.getElementById('hasil-search');
const isiAwal = hasilSearch.innerHTML;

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
});
</script>
</body>
</html>
