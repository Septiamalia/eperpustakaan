<?php
session_start();
include 'config/koneksi.php';

$isLoggedIn = isset($_SESSION['role']) && isset($_SESSION['id_user']);
$role = $isLoggedIn ? $_SESSION['role'] : null;
$namaUser = $isLoggedIn ? ($_SESSION['nama'] ?? 'Pengguna') : null;
$dashboardUrl = ($role === 'admin') ? 'admin/dashboard.php' : 'member/dashboard.php';

// Statistik ringkas
$totalBuku = 0;
$totalKategori = 0;
$totalUlasan = 0;

if ($res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM buku")) {
    $totalBuku = (int) mysqli_fetch_assoc($res)['total'];
}
if ($res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM kategori")) {
    $totalKategori = (int) mysqli_fetch_assoc($res)['total'];
}
if ($res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM ulasan")) {
    $totalUlasan = (int) mysqli_fetch_assoc($res)['total'];
}

// Daftar kategori
$kategoriList = [];
if ($resKat = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC")) {
    while ($row = mysqli_fetch_assoc($resKat)) {
        $kategoriList[] = $row;
    }
}

// Daftar buku beserta nama kategori & rata-rata rating
$bukuList = [];
$sqlBuku = "
    SELECT 
        b.id_buku,
        b.judul,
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
if ($resBuku = mysqli_query($conn, $sqlBuku)) {
    while ($row = mysqli_fetch_assoc($resBuku)) {
        $bukuList[] = $row;
    }
}

// Buku unggulan untuk hero
$featuredBook = !empty($bukuList) ? $bukuList[0] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ePerpustakaan - Perpustakaan Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(to right, #eef2ff, #f8fafc);
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-custom {
            background: #ffffff;
            padding: 16px 28px;
            border-radius: 22px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }

        .logo {
            font-size: 26px;
            font-weight: 700;
            color: #4e73df;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .search-box {
            border-radius: 12px;
            padding: 10px 14px;
            border: 1px solid #e5e7eb;
            min-width: 240px;
        }

        .search-box:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.15);
        }

        .hero {
            background: linear-gradient(135deg, #4e73df, #6c63ff);
            border-radius: 28px;
            padding: 48px 42px;
            color: #ffffff;
            box-shadow: 0 15px 35px rgba(78, 115, 223, 0.22);
        }

        .hero h1 {
            font-weight: 700;
            font-size: clamp(28px, 4vw, 44px);
            line-height: 1.2;
        }

        .hero p {
            opacity: 0.92;
            font-size: 16px;
        }

        .featured-card {
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 22px;
            padding: 20px;
            text-align: center;
        }

        .featured-card img {
            height: 210px;
            width: 150px;
            object-fit: cover;
            border-radius: 14px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.25);
            background: #ffffff;
        }

        .stats-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 22px;
            text-align: center;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
            transition: transform 0.25s ease;
        }

        .stats-card:hover {
            transform: translateY(-4px);
        }

        .stats-card h3 {
            font-weight: 700;
            color: #4e73df;
            margin-bottom: 4px;
        }

        .filter-pill {
            border-radius: 999px;
            padding: 8px 18px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid #dbe2ef;
            background: #ffffff;
            color: #4b5563;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .filter-pill:hover,
        .filter-pill.active {
            background: #4e73df;
            color: #ffffff;
            border-color: #4e73df;
            box-shadow: 0 4px 12px rgba(78, 115, 223, 0.25);
        }

        .card-book {
            border: none;
            border-radius: 22px;
            overflow: hidden;
            transition: transform 0.28s ease, box-shadow 0.28s ease;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            background: #ffffff;
            height: 100%;
        }

        .card-book:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 28px rgba(78, 115, 223, 0.14);
        }

        .card-book img {
            height: 220px;
            width: 100%;
            object-fit: contain;
            background-color: #f8f9fa;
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
        }

        .badge-kategori {
            background: #eef2ff;
            color: #4e73df;
            font-weight: 500;
            font-size: 12px;
            border-radius: 8px;
            padding: 4px 10px;
            display: inline-block;
        }

        .btn-primary-custom {
            background: #4e73df;
            border: none;
            color: #ffffff;
            border-radius: 12px;
            padding: 9px 14px;
            font-weight: 500;
            font-size: 13px;
        }

        .btn-primary-custom:hover {
            background: #3b5ec9;
            color: #ffffff;
        }

        .empty-state {
            background: #ffffff;
            border-radius: 22px;
            padding: 48px 24px;
            text-align: center;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
        }

        footer {
            margin-top: auto;
            padding: 24px 0;
            color: #6b7280;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container py-4">

    <!-- Navbar -->
    <nav class="navbar-custom d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <a href="index.php" class="logo">
            <i class="fa-solid fa-book-open-reader"></i>
            <span>ePerpustakaan</span>
        </a>

        <div class="d-flex align-items-center flex-wrap gap-2">
            <div class="input-group" style="width: auto;">
                <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px;">
                    <i class="fa-solid fa-magnifying-glass text-muted"></i>
                </span>
                <input
                    type="text"
                    id="searchInput"
                    class="form-control search-box border-start-0"
                    style="border-radius: 0 12px 12px 0;"
                    placeholder="Cari judul buku..."
                >
            </div>

            <?php if ($isLoggedIn): ?>
                <span class="text-muted small d-none d-md-inline ms-2">
                    Halo, <strong><?= htmlspecialchars($namaUser) ?></strong>
                </span>
                <a href="<?= htmlspecialchars($dashboardUrl) ?>" class="btn btn-primary-custom">
                    <i class="fa-solid fa-gauge-high me-1"></i> Dashboard
                </a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm" style="border-radius: 12px; padding: 9px 14px;">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                </a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-primary" style="border-radius: 12px; padding: 9px 18px; font-size: 14px;">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk
                </a>
                <a href="register.php" class="btn btn-primary-custom" style="padding: 9px 18px; font-size: 14px;">
                    <i class="fa-solid fa-user-plus me-1"></i> Daftar
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-light text-primary mb-3 px-3 py-2 rounded-pill fw-semibold">
                    <i class="fa-solid fa-sparkles me-1"></i> Perpustakaan Digital
                </span>
                <h1 class="mb-3">Baca Buku Favoritmu Kapan Saja &amp; Di Mana Saja</h1>
                <p class="mb-4">
                    Jelajahi berbagai koleksi buku digital mulai dari pengembangan diri, bisnis, psikologi, hingga novel pilihan secara praktis.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#katalog" class="btn btn-light btn-lg fw-semibold px-4" style="border-radius: 14px; color: #4e73df;">
                        <i class="fa-solid fa-compass me-2"></i>Jelajahi Katalog
                    </a>
                    <?php if ($isLoggedIn): ?>
                        <a href="<?= htmlspecialchars($dashboardUrl) ?>" class="btn btn-outline-light btn-lg px-4" style="border-radius: 14px;">
                            Ke Dashboard
                        </a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-outline-light btn-lg px-4" style="border-radius: 14px;">
                            Daftar Gratis
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <?php if ($featuredBook): ?>
                    <div class="featured-card">
                        <small class="text-uppercase fw-semibold d-block mb-2" style="letter-spacing: 1px; opacity: 0.9;">
                            Rekomendasi Terbaru
                        </small>
                        <img
                            src="assets/img/<?= htmlspecialchars(trim($featuredBook['cover'])) ?>"
                            alt="<?= htmlspecialchars($featuredBook['judul']) ?>"
                            onerror="this.src='https://placehold.co/150x210/eef2ff/4e73df?text=No+Cover'"
                        >
                        <h5 class="mt-3 mb-1 fw-bold"><?= htmlspecialchars($featuredBook['judul']) ?></h5>
                        <p class="small mb-3" style="opacity: 0.85;">
                            <?= htmlspecialchars($featuredBook['nama_kategori']) ?> &bull; <?= htmlspecialchars($featuredBook['tahun_terbit']) ?>
                        </p>
                        <?php if ($isLoggedIn): ?>
                            <a href="member/baca.php?id=<?= (int) $featuredBook['id_buku'] ?>" class="btn btn-light btn-sm fw-semibold px-3" style="border-radius: 10px; color: #4e73df;">
                                <i class="fa-solid fa-book-open me-1"></i> Baca Sekarang
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-light btn-sm fw-semibold px-3" style="border-radius: 10px; color: #4e73df;">
                                <i class="fa-solid fa-lock me-1"></i> Login untuk Membaca
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Statistik -->
    <section class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="stats-card">
                <h3><?= $totalBuku ?></h3>
                <p class="text-muted mb-0"><i class="fa-solid fa-book me-1 text-primary"></i> Total Koleksi Buku</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <h3><?= $totalKategori ?></h3>
                <p class="text-muted mb-0"><i class="fa-solid fa-layer-group me-1 text-primary"></i> Kategori Tersedia</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <h3><?= $totalUlasan ?></h3>
                <p class="text-muted mb-0"><i class="fa-solid fa-star me-1 text-warning"></i> Ulasan Pembaca</p>
            </div>
        </div>
    </section>

    <!-- Katalog Buku -->
    <section id="katalog">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Katalog Buku</h2>
                <p class="text-muted mb-0 small">Pilih kategori atau cari judul buku yang ingin kamu baca.</p>
            </div>
            <span class="text-muted small" id="bookCountText">
                Menampilkan <?= count($bukuList) ?> buku
            </span>
        </div>

        <!-- Filter Kategori -->
        <div class="d-flex flex-wrap gap-2 mb-4" id="categoryFilters">
            <button type="button" class="filter-pill active" data-category="all">Semua</button>
            <?php foreach ($kategoriList as $kat): ?>
                <button
                    type="button"
                    class="filter-pill"
                    data-category="<?= (int) $kat['id_kategori'] ?>"
                >
                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Grid Buku -->
        <div class="row g-4" id="bookGrid">
            <?php if (!empty($bukuList)): ?>
                <?php foreach ($bukuList as $buku): ?>
                    <?php
                        $rating = $buku['avg_rating'] ? $buku['avg_rating'] : '0.0';
                        $coverFile = trim($buku['cover']);
                    ?>
                    <div
                        class="col-xl-3 col-lg-4 col-md-6 book-item"
                        data-title="<?= htmlspecialchars(strtolower($buku['judul'])) ?>"
                        data-category="<?= (int) $buku['id_kategori'] ?>"
                    >
                        <div class="card card-book">
                            <img
                                src="assets/img/<?= htmlspecialchars($coverFile) ?>"
                                alt="<?= htmlspecialchars($buku['judul']) ?>"
                                onerror="this.src='https://placehold.co/220x300/eef2ff/4e73df?text=No+Cover'"
                            >
                            <div class="card-body d-flex flex-column p-3">
                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                    <span class="badge-kategori">
                                        <?= htmlspecialchars($buku['nama_kategori']) ?>
                                    </span>
                                    <small class="text-warning fw-semibold">
                                        <i class="fa-solid fa-star"></i> <?= $rating ?>
                                    </small>
                                </div>

                                <div class="book-title mb-1" title="<?= htmlspecialchars($buku['judul']) ?>">
                                    <?= htmlspecialchars($buku['judul']) ?>
                                </div>

                                <small class="text-muted mb-3">
                                    Tahun: <?= htmlspecialchars($buku['tahun_terbit']) ?> &bull; Stok: <?= (int) $buku['stok'] ?>
                                </small>

                                <div class="mt-auto d-flex gap-2">
                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary btn-sm flex-fill btn-detail"
                                        style="border-radius: 12px;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-id="<?= (int) $buku['id_buku'] ?>"
                                        data-judul="<?= htmlspecialchars($buku['judul']) ?>"
                                        data-kategori="<?= htmlspecialchars($buku['nama_kategori']) ?>"
                                        data-tahun="<?= htmlspecialchars($buku['tahun_terbit']) ?>"
                                        data-stok="<?= (int) $buku['stok'] ?>"
                                        data-rating="<?= $rating ?>"
                                        data-ulasan="<?= (int) $buku['jumlah_ulasan'] ?>"
                                        data-cover="assets/img/<?= htmlspecialchars($coverFile) ?>"
                                    >
                                        <i class="fa-solid fa-circle-info me-1"></i> Detail
                                    </button>

                                    <?php if ($isLoggedIn): ?>
                                        <a
                                            href="member/baca.php?id=<?= (int) $buku['id_buku'] ?>"
                                            class="btn btn-primary-custom flex-fill text-center"
                                        >
                                            <i class="fa-solid fa-book-open me-1"></i> Baca
                                        </a>
                                    <?php else: ?>
                                        <a
                                            href="login.php"
                                            class="btn btn-primary-custom flex-fill text-center"
                                        >
                                            <i class="fa-solid fa-right-to-bracket me-1"></i> Baca
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="empty-state">
                        <i class="fa-solid fa-book-open fa-3x text-primary mb-3"></i>
                        <h5 class="fw-bold">Belum Ada Koleksi Buku</h5>
                        <p class="text-muted mb-0">Silakan login sebagai admin untuk menambahkan buku ke perpustakaan.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pesan jika filter/pencarian kosong -->
        <div class="empty-state mt-4 d-none" id="noResultsMessage">
            <i class="fa-solid fa-magnifying-glass fa-3x text-muted mb-3"></i>
            <h5 class="fw-bold">Buku Tidak Ditemukan</h5>
            <p class="text-muted mb-0">Coba gunakan kata kunci lain atau pilih kategori "Semua".</p>
        </div>
    </section>

</div>

<!-- Modal Detail Buku -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 22px; border: none;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Detail Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 align-items-center">
                    <div class="col-sm-5 text-center">
                        <img
                            id="modalCover"
                            src=""
                            alt="Cover Buku"
                            class="img-fluid rounded-4 shadow-sm"
                            style="max-height: 220px; object-fit: contain; background: #f8f9fa; padding: 8px;"
                            onerror="this.src='https://placehold.co/220x300/eef2ff/4e73df?text=No+Cover'"
                        >
                    </div>
                    <div class="col-sm-7">
                        <span class="badge-kategori mb-2" id="modalKategori"></span>
                        <h5 class="fw-bold mb-2" id="modalJudul"></h5>
                        <ul class="list-unstyled small text-muted mb-3">
                            <li class="mb-1"><i class="fa-solid fa-calendar me-2 text-primary"></i>Tahun Terbit: <strong id="modalTahun"></strong></li>
                            <li class="mb-1"><i class="fa-solid fa-boxes-stacked me-2 text-primary"></i>Stok Tersedia: <strong id="modalStok"></strong></li>
                            <li><i class="fa-solid fa-star me-2 text-warning"></i>Rating: <strong id="modalRating"></strong> (<span id="modalUlasan"></span> ulasan)</li>
                        </ul>
                        <?php if ($isLoggedIn): ?>
                            <a id="modalBacaBtn" href="#" class="btn btn-primary-custom w-100">
                                <i class="fa-solid fa-book-open me-1"></i> Baca Buku Sekarang
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary-custom w-100">
                                <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk untuk Membaca
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center">
    <div class="container">
        &copy; <?= date('Y') ?> <strong>ePerpustakaan</strong>. Perpustakaan Digital.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const filterButtons = document.querySelectorAll('.filter-pill');
    const bookItems = document.querySelectorAll('.book-item');
    const noResultsMessage = document.getElementById('noResultsMessage');
    const bookCountText = document.getElementById('bookCountText');

    let activeCategory = 'all';

    function filterBooks() {
        const keyword = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        bookItems.forEach(item => {
            const title = item.getAttribute('data-title') || '';
            const category = item.getAttribute('data-category') || '';

            const matchesSearch = title.includes(keyword);
            const matchesCategory = (activeCategory === 'all') || (category === activeCategory);

            if (matchesSearch && matchesCategory) {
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
            if (visibleCount === 0 && bookItems.length > 0) {
                noResultsMessage.classList.remove('d-none');
            } else {
                noResultsMessage.classList.add('d-none');
            }
        }
    }

    searchInput.addEventListener('input', filterBooks);

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeCategory = this.getAttribute('data-category');
            filterBooks();
        });
    });

    // Populate modal detail buku
    const detailButtons = document.querySelectorAll('.btn-detail');
    detailButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('modalCover').src = this.dataset.cover;
            document.getElementById('modalKategori').textContent = this.dataset.kategori;
            document.getElementById('modalJudul').textContent = this.dataset.judul;
            document.getElementById('modalTahun').textContent = this.dataset.tahun;
            document.getElementById('modalStok').textContent = this.dataset.stok;
            document.getElementById('modalRating').textContent = this.dataset.rating;
            document.getElementById('modalUlasan').textContent = this.dataset.ulasan;

            const bacaBtn = document.getElementById('modalBacaBtn');
            if (bacaBtn) {
                bacaBtn.href = 'member/baca.php?id=' + this.dataset.id;
            }
        });
    });
});
</script>

</body>
</html>
