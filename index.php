<?php
include 'config/koneksi.php';
include 'config/functions.php';

$isLoggedIn = isset($_SESSION['role']) && isset($_SESSION['id_user']);
$role = $isLoggedIn ? $_SESSION['role'] : null;
$namaUser = $isLoggedIn ? ($_SESSION['nama'] ?? 'Pengguna') : null;
$dashboardUrl = ($role === 'admin') ? 'admin/dashboard.php' : 'member/dashboard.php';

$totalBuku = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM buku")['total'] ?? 0);
$totalKategori = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM kategori")['total'] ?? 0);
$totalUlasan = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM ulasan")['total'] ?? 0);

$kategoriList = dbFetchAll($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");

$sqlBuku = "
    SELECT 
        b.id_buku,
        b.judul,
        b.tipe,
        b.penulis,
        b.tahun_terbit,
        b.stok,
        b.cover,
        b.id_kategori,
        COALESCE(k.nama_kategori, 'Umum') AS nama_kategori,
        ROUND(AVG(u.rating), 1) AS avg_rating,
        COUNT(u.id_ulasan) AS jumlah_ulasan
    FROM buku b
    LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
    LEFT JOIN ulasan u ON b.id_buku = u.id_buku
    GROUP BY b.id_buku
    ORDER BY b.id_buku DESC
";
$bukuList = dbFetchAll($conn, $sqlBuku);
$featuredBook = $bukuList[0] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ePerpustakaan - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            background: #f4f7fe;
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-custom {
            background: #ffffff;
            padding: 16px 24px;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }
        .logo {
            font-size: 22px;
            font-weight: 700;
            color: #4e73df;
            text-decoration: none;
        }
        .search-box {
            border-radius: 10px;
            padding: 9px 14px;
            border: 1px solid #e5e7eb;
            min-width: 220px;
        }
        .search-box:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.12);
        }
        .hero {
            background: linear-gradient(135deg, #4e73df, #6c63ff);
            border-radius: 24px;
            padding: 44px 38px;
            color: #ffffff;
        }
        .hero h1 {
            font-weight: 700;
            font-size: clamp(26px, 3.6vw, 40px);
            line-height: 1.25;
        }
        .featured-card {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            border-radius: 18px;
            padding: 20px;
            text-align: center;
        }
        .featured-card img {
            height: 195px;
            width: 140px;
            object-fit: cover;
            border-radius: 12px;
            background: #ffffff;
        }
        .stats-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }
        .stats-card h3 {
            font-weight: 700;
            color: #4e73df;
            margin-bottom: 4px;
        }
        .filter-pill {
            border-radius: 999px;
            padding: 7px 16px;
            font-size: 13px;
            font-weight: 500;
            border: 1px solid #dbe2ef;
            background: #ffffff;
            color: #4b5563;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .filter-pill:hover,
        .filter-pill.active {
            background: #4e73df;
            color: #ffffff;
            border-color: #4e73df;
        }
        .card-book {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            background: #ffffff;
            height: 100%;
        }
        .card-book:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(78, 115, 223, 0.12);
        }
        .card-book img {
            height: 210px;
            width: 100%;
            object-fit: contain;
            background-color: #f8fafc;
            padding: 12px;
        }
        .book-title {
            font-size: 15px;
            font-weight: 600;
            color: #111827;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 44px;
            text-decoration: none;
        }
        .book-title:hover {
            color: #4e73df;
        }
        .badge-kategori {
            background: #eef2ff;
            color: #4e73df;
            font-weight: 500;
            font-size: 11px;
            border-radius: 8px;
            padding: 4px 9px;
        }
        .badge-ebook {
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 600;
            font-size: 11px;
            border-radius: 8px;
            padding: 4px 9px;
        }
        .badge-fisik {
            background: #dcfce7;
            color: #15803d;
            font-weight: 600;
            font-size: 11px;
            border-radius: 8px;
            padding: 4px 9px;
        }
        .btn-primary-custom {
            background: #4e73df;
            border: none;
            color: #ffffff;
            border-radius: 10px;
            padding: 8px 14px;
            font-weight: 500;
            font-size: 13px;
        }
        .btn-primary-custom:hover {
            background: #3b5ec9;
            color: #ffffff;
        }
        .empty-state {
            background: #ffffff;
            border-radius: 18px;
            padding: 44px 24px;
            text-align: center;
        }
        footer {
            margin-top: auto;
            padding: 24px 0;
            color: #6b7280;
            font-size: 13px;
        }
    </style>
</head>
<body>
<div class="container py-4">
    <nav class="navbar-custom d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <a href="index.php" class="logo">ePerpustakaan</a>

        <div class="d-flex align-items-center flex-wrap gap-2">
            <input type="text" id="searchInput" class="form-control search-box" placeholder="Cari judul atau penulis...">

            <?php if ($isLoggedIn): ?>
                <span class="text-muted small d-none d-md-inline ms-2">
                    Halo, <strong><?= e($namaUser) ?></strong>
                </span>
                <a href="<?= e($dashboardUrl) ?>" class="btn btn-primary-custom">Dashboard</a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm" style="border-radius: 10px; padding: 8px 14px;">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-primary btn-sm" style="border-radius: 10px; padding: 8px 16px;">Masuk</a>
                <a href="register.php" class="btn btn-primary-custom" style="padding: 8px 16px;">Daftar</a>
            <?php endif; ?>
        </div>
    </nav>

    <section class="hero mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h1 class="mb-3">Baca Buku Favoritmu Kapan Saja &amp; Di Mana Saja</h1>
                <p class="mb-4 opacity-90">
                    Jelajahi koleksi e-book untuk dibaca langsung secara online maupun buku fisik yang dapat dipinjam atau di-booking.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#katalog" class="btn btn-light fw-semibold px-4 py-2" style="border-radius: 12px; color: #4e73df;">Jelajahi Katalog</a>
                    <?php if ($isLoggedIn): ?>
                        <a href="<?= e($dashboardUrl) ?>" class="btn btn-outline-light px-4 py-2" style="border-radius: 12px;">Ke Dashboard</a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-outline-light px-4 py-2" style="border-radius: 12px;">Daftar Gratis</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <?php if ($featuredBook): ?>
                    <div class="featured-card">
                        <small class="text-uppercase fw-semibold d-block mb-2 opacity-75">Rekomendasi Terbaru</small>
                        <img
                            src="assets/img/<?= e(trim((string) $featuredBook['cover'])) ?>"
                            alt="<?= e($featuredBook['judul']) ?>"
                            onerror="this.src='assets/img/default.png'"
                        >
                        <h5 class="mt-3 mb-1 fw-bold"><?= e($featuredBook['judul']) ?></h5>
                        <p class="small mb-3 opacity-75">
                            <?= e($featuredBook['nama_kategori']) ?> &bull; <?= e($featuredBook['tahun_terbit']) ?>
                        </p>
                        <a href="detail.php?id=<?= (int) $featuredBook['id_buku'] ?>" class="btn btn-light btn-sm fw-semibold px-3" style="border-radius: 10px; color: #4e73df;">
                            Lihat Detail
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="stats-card">
                <h3><?= $totalBuku ?></h3>
                <p class="text-muted small mb-0">Total Koleksi Buku</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <h3><?= $totalKategori ?></h3>
                <p class="text-muted small mb-0">Kategori Tersedia</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <h3><?= $totalUlasan ?></h3>
                <p class="text-muted small mb-0">Ulasan Pembaca</p>
            </div>
        </div>
    </section>

    <section id="katalog">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h2 class="fw-bold h4 mb-1">Katalog Buku</h2>
                <p class="text-muted mb-0 small">Pilih kategori, tipe buku, atau cari judul yang Anda inginkan.</p>
            </div>
            <span class="text-muted small" id="bookCountText">Menampilkan <?= count($bukuList) ?> buku</span>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-3" id="typeFilters">
            <button type="button" class="filter-pill active" data-type="all">Semua Tipe</button>
            <button type="button" class="filter-pill" data-type="ebook">E-Book</button>
            <button type="button" class="filter-pill" data-type="fisik">Buku Fisik</button>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4" id="categoryFilters">
            <button type="button" class="filter-pill active" data-category="all">Semua Kategori</button>
            <?php foreach ($kategoriList as $kat): ?>
                <button type="button" class="filter-pill" data-category="<?= (int) $kat['id_kategori'] ?>">
                    <?= e($kat['nama_kategori']) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="row g-4" id="bookGrid">
            <?php if (!empty($bukuList)): ?>
                <?php foreach ($bukuList as $buku): ?>
                    <?php
                        $rating = $buku['avg_rating'] ? $buku['avg_rating'] : '0.0';
                        $coverFile = trim((string) $buku['cover']);
                        $isEbook = $buku['tipe'] === 'ebook';
                    ?>
                    <div
                        class="col-xl-3 col-lg-4 col-md-6 book-item"
                        data-title="<?= e(strtolower($buku['judul'] . ' ' . ($buku['penulis'] ?? ''))) ?>"
                        data-category="<?= (int) $buku['id_kategori'] ?>"
                        data-type="<?= e($buku['tipe']) ?>"
                    >
                        <div class="card card-book">
                            <a href="detail.php?id=<?= (int) $buku['id_buku'] ?>">
                                <img
                                    src="assets/img/<?= e($coverFile) ?>"
                                    alt="<?= e($buku['judul']) ?>"
                                    onerror="this.src='assets/img/default.png'"
                                >
                            </a>
                            <div class="card-body d-flex flex-column p-3">
                                <div class="mb-2 d-flex justify-content-between align-items-center gap-1 flex-wrap">
                                    <span class="badge-kategori"><?= e($buku['nama_kategori']) ?></span>
                                    <span class="<?= $isEbook ? 'badge-ebook' : 'badge-fisik' ?>">
                                        <?= $isEbook ? 'E-Book' : 'Fisik' ?>
                                    </span>
                                </div>

                                <a href="detail.php?id=<?= (int) $buku['id_buku'] ?>" class="book-title mb-1" title="<?= e($buku['judul']) ?>">
                                    <?= e($buku['judul']) ?>
                                </a>

                                <small class="text-muted mb-1"><?= e($buku['penulis'] ?: 'Anonim') ?></small>
                                <small class="text-muted mb-3">
                                    Rating <?= e($rating) ?> &bull;
                                    <?= $isEbook ? 'Baca Online' : ((int) $buku['stok'] > 0 ? 'Stok ' . (int) $buku['stok'] : 'Stok Habis') ?>
                                </small>

                                <div class="mt-auto d-flex gap-2">
                                    <a href="detail.php?id=<?= (int) $buku['id_buku'] ?>" class="btn btn-outline-secondary btn-sm flex-fill text-center" style="border-radius: 10px;">
                                        Detail
                                    </a>

                                    <?php if ($isEbook): ?>
                                        <a href="<?= $isLoggedIn ? 'member/baca.php?id=' . (int) $buku['id_buku'] : 'login.php' ?>" class="btn btn-primary-custom flex-fill text-center">Baca</a>
                                    <?php elseif ((int) $buku['stok'] > 0): ?>
                                        <a href="<?= $isLoggedIn ? 'api/pinjam.php?id=' . (int) $buku['id_buku'] : 'login.php' ?>" class="btn btn-success btn-sm flex-fill text-center" style="border-radius: 10px;">Pinjam</a>
                                    <?php else: ?>
                                        <a href="<?= $isLoggedIn ? 'api/booking.php?aksi=buat&id=' . (int) $buku['id_buku'] : 'login.php' ?>" class="btn btn-warning btn-sm flex-fill text-center text-dark" style="border-radius: 10px;">Booking</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="empty-state">
                        <h5 class="fw-bold">Belum Ada Koleksi Buku</h5>
                        <p class="text-muted mb-0 small">Silakan login sebagai admin untuk menambahkan buku ke perpustakaan.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="empty-state mt-4 d-none" id="noResultsMessage">
            <h5 class="fw-bold">Buku Tidak Ditemukan</h5>
            <p class="text-muted mb-0 small">Coba gunakan kata kunci lain atau ubah filter.</p>
        </div>
    </section>
</div>

<footer class="text-center">
    <div class="container">&copy; <?= date('Y') ?> <strong>ePerpustakaan</strong>. Perpustakaan Digital.</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const catButtons = document.querySelectorAll('#categoryFilters .filter-pill');
    const typeButtons = document.querySelectorAll('#typeFilters .filter-pill');
    const bookItems = document.querySelectorAll('.book-item');
    const noResultsMessage = document.getElementById('noResultsMessage');
    const bookCountText = document.getElementById('bookCountText');

    let activeCategory = 'all';
    let activeType = 'all';

    function filterBooks() {
        const keyword = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        bookItems.forEach(item => {
            const title = item.getAttribute('data-title') || '';
            const category = item.getAttribute('data-category') || '';
            const type = item.getAttribute('data-type') || '';

            const matchesSearch = title.includes(keyword);
            const matchesCategory = (activeCategory === 'all') || (category === activeCategory);
            const matchesType = (activeType === 'all') || (type === activeType);

            if (matchesSearch && matchesCategory && matchesType) {
                item.classList.remove('d-none');
                visibleCount++;
            } else {
                item.classList.add('d-none');
            }
        });

        if (bookCountText) {
            bookCountText.textContent = `Menampilkan ${visibleCount} buku`;
        }

        if (noResultsMessage) {
            noResultsMessage.classList.toggle('d-none', !(visibleCount === 0 && bookItems.length > 0));
        }
    }

    searchInput.addEventListener('input', filterBooks);

    catButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            catButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeCategory = this.getAttribute('data-category');
            filterBooks();
        });
    });

    typeButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            typeButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeType = this.getAttribute('data-type');
            filterBooks();
        });
    });
});
</script>
</body>
</html>
