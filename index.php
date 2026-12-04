<?php
include_once 'config/koneksi.php';
include_once 'config/functions.php';
sendNoCacheHeaders();

$isLoggedIn = isset($_SESSION['role']) && isset($_SESSION['id_user']);
$role = $isLoggedIn ? $_SESSION['role'] : null;
$namaUser = $isLoggedIn ? ($_SESSION['nama'] ?? 'Pengguna') : null;
$dashboardUrl = ($role === 'admin') ? 'admin/dashboard.php' : 'member/dashboard.php';

$totalBuku = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM buku")['total'] ?? 0);
$totalKategori = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM kategori")['total'] ?? 0);
$totalUlasan = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM ulasan")['total'] ?? 0);

$kategoriList = dbFetchAll($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");

$q = trim($_GET['q'] ?? '');
$tipe = $_GET['tipe'] ?? 'all';
if (!in_array($tipe, ['all', 'ebook', 'fisik'], true)) {
    $tipe = 'all';
}
$kategori = (int) ($_GET['kategori'] ?? 0);
$sort = $_GET['sort'] ?? 'terbaru';
if (!in_array($sort, ['terbaru', 'rating', 'terpopuler'], true)) {
    $sort = 'terbaru';
}
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 12;

$whereClauses = [];
$types = '';
$params = [];

if ($q !== '') {
    $whereClauses[] = "(b.judul LIKE ? OR b.penulis LIKE ?)";
    $types .= 'ss';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
}
if ($tipe !== 'all') {
    $whereClauses[] = "b.tipe = ?";
    $types .= 's';
    $params[] = $tipe;
}
if ($kategori > 0) {
    $whereClauses[] = "b.id_kategori = ?";
    $types .= 'i';
    $params[] = $kategori;
}

$whereSql = !empty($whereClauses) ? ('WHERE ' . implode(' AND ', $whereClauses)) : '';

$countRow = dbFetchOne($conn, "SELECT COUNT(*) AS total FROM buku b $whereSql", $types, $params);
$totalFiltered = (int) ($countRow['total'] ?? 0);
$totalPages = max(1, (int) ceil($totalFiltered / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$orderBySql = "ORDER BY b.id_buku DESC";
if ($sort === 'rating') {
    $orderBySql = "ORDER BY avg_rating DESC, b.id_buku DESC";
} elseif ($sort === 'terpopuler') {
    $orderBySql = "ORDER BY popularitas DESC, b.id_buku DESC";
}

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
        COUNT(DISTINCT u.id_ulasan) AS jumlah_ulasan,
        (COUNT(DISTINCT p.id_peminjaman) + COUNT(DISTINCT f.id_favorit)) AS popularitas
    FROM buku b
    LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
    LEFT JOIN ulasan u ON b.id_buku = u.id_buku
    LEFT JOIN peminjaman p ON b.id_buku = p.id_buku
    LEFT JOIN favorit f ON b.id_buku = f.id_buku
    $whereSql
    GROUP BY b.id_buku
    $orderBySql
    LIMIT ? OFFSET ?
";

$listTypes = $types . 'ii';
$listParams = array_merge($params, [$perPage, $offset]);
$bukuList = dbFetchAll($conn, $sqlBuku, $listTypes, $listParams);

$featuredBook = dbFetchOne(
    $conn,
    "SELECT b.id_buku, b.judul, b.tahun_terbit, b.cover, COALESCE(k.nama_kategori, 'Umum') AS nama_kategori
     FROM buku b
     LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
     ORDER BY b.id_buku DESC
     LIMIT 1"
);

if (!function_exists('buildCatalogUrl')) {
    function buildCatalogUrl(array $overrides = []): string
    {
        $current = [
            'q' => $_GET['q'] ?? '',
            'tipe' => $_GET['tipe'] ?? 'all',
            'kategori' => $_GET['kategori'] ?? 0,
            'sort' => $_GET['sort'] ?? 'terbaru',
            'page' => $_GET['page'] ?? 1,
        ];
        $merged = array_merge($current, $overrides);
        $clean = [];
        foreach ($merged as $k => $v) {
            if ($v === '' || $v === 'all' || ($k === 'kategori' && (int) $v === 0) || ($k === 'page' && (int) $v === 1) || ($k === 'sort' && $v === 'terbaru')) {
                continue;
            }
            $clean[$k] = $v;
        }
        $qs = http_build_query($clean);
        return 'index.php' . ($qs !== '' ? '?' . $qs : '') . '#katalog';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ePerpustakaan - Perpustakaan Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/public.css">
</head>
<body>
<div class="container page-section">
    <nav class="navbar">
        <a href="index.php" class="navbar-brand"><i class="fa-solid fa-book-open"></i> ePerpustakaan</a>
        <button type="button" class="nav-toggle" data-target="mainNav"><i class="fa-solid fa-bars"></i> Menu</button>

        <div class="nav-collapse" id="mainNav">
            <ul class="nav-links">
                <li><a class="nav-link active" href="#katalog">Katalog</a></li>
                <?php if ($isLoggedIn): ?>
                    <li><a class="nav-link" href="<?= e($dashboardUrl) ?>">Dashboard</a></li>
                <?php endif; ?>
            </ul>

            <div class="nav-actions">
                <?php if ($isLoggedIn): ?>
                    <div class="dropdown">
                        <button type="button" class="btn btn-outline btn-sm" data-dropdown-toggle>
                            <i class="fa-solid fa-user"></i> <?= e($namaUser) ?>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= e($dashboardUrl) ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                            <li><div class="dropdown-divider"></div></li>
                            <li><a class="dropdown-item danger" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-navy btn-sm">Masuk</a>
                    <a href="register.php" class="btn btn-primary btn-sm">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-grid">
            <div>
                <h1>Baca Buku Favoritmu Kapan Saja &amp; Di Mana Saja</h1>
                <p>Jelajahi koleksi e-book untuk dibaca langsung secara online maupun buku fisik yang dapat dipinjam atau di-booking.</p>
                <div class="flex-row">
                    <a href="#katalog" class="btn btn-light">Jelajahi Katalog</a>
                    <?php if ($isLoggedIn): ?>
                        <a href="<?= e($dashboardUrl) ?>" class="btn btn-outline-light">Ke Dashboard</a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-outline-light">Daftar Gratis</a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($featuredBook): ?>
                <div class="featured-box">
                    <div class="text-xs fw-semibold" style="opacity: 0.78; text-transform: uppercase;">Rekomendasi Terbaru</div>
                    <img
                        src="assets/img/<?= e(trim((string) $featuredBook['cover'])) ?>"
                        alt="<?= e($featuredBook['judul']) ?>"
                        onerror="this.src='assets/img/default.png'"
                    >
                    <div class="fw-semibold mb-1"><?= e($featuredBook['judul']) ?></div>
                    <div class="text-xs mb-3" style="opacity: 0.8;">
                        <?= e($featuredBook['nama_kategori']) ?> &bull; <?= e($featuredBook['tahun_terbit']) ?>
                    </div>
                    <a href="detail.php?id=<?= (int) $featuredBook['id_buku'] ?>" class="btn btn-light btn-sm">Lihat Detail</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="grid-3 mb-4">
        <div class="stats-card">
            <div class="stat-num"><?= $totalBuku ?></div>
            <div class="stat-label">Total Koleksi Buku</div>
        </div>
        <div class="stats-card">
            <div class="stat-num"><?= $totalKategori ?></div>
            <div class="stat-label">Kategori Tersedia</div>
        </div>
        <div class="stats-card">
            <div class="stat-num"><?= $totalUlasan ?></div>
            <div class="stat-label">Ulasan Pembaca</div>
        </div>
    </section>

    <section id="katalog">
        <div class="flex-between mb-3">
            <div>
                <h2 class="mb-1">Katalog Buku</h2>
                <p class="text-muted text-small">Menampilkan <?= count($bukuList) ?> dari <?= $totalFiltered ?> buku (Halaman <?= $page ?> / <?= $totalPages ?>).</p>
            </div>
            <form method="GET" action="index.php#katalog" class="search-inline">
                <?php if ($tipe !== 'all'): ?>
                    <input type="hidden" name="tipe" value="<?= e($tipe) ?>">
                <?php endif; ?>
                <?php if ($kategori > 0): ?>
                    <input type="hidden" name="kategori" value="<?= $kategori ?>">
                <?php endif; ?>
                <?php if ($sort !== 'terbaru'): ?>
                    <input type="hidden" name="sort" value="<?= e($sort) ?>">
                <?php endif; ?>
                <input type="text" name="q" class="form-control" value="<?= e($q) ?>" placeholder="Cari judul atau penulis...">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
            </form>
        </div>

        <div class="flex-between mb-2">
            <div class="filter-bar">
                <a href="<?= e(buildCatalogUrl(['tipe' => 'all', 'page' => 1])) ?>" class="filter-pill <?= $tipe === 'all' ? 'active' : '' ?>">Semua Tipe</a>
                <a href="<?= e(buildCatalogUrl(['tipe' => 'ebook', 'page' => 1])) ?>" class="filter-pill <?= $tipe === 'ebook' ? 'active' : '' ?>">E-Book</a>
                <a href="<?= e(buildCatalogUrl(['tipe' => 'fisik', 'page' => 1])) ?>" class="filter-pill <?= $tipe === 'fisik' ? 'active' : '' ?>">Buku Fisik</a>
            </div>
            <div class="filter-bar">
                <a href="<?= e(buildCatalogUrl(['sort' => 'terbaru', 'page' => 1])) ?>" class="filter-pill <?= $sort === 'terbaru' ? 'active' : '' ?>">Terbaru</a>
                <a href="<?= e(buildCatalogUrl(['sort' => 'rating', 'page' => 1])) ?>" class="filter-pill <?= $sort === 'rating' ? 'active' : '' ?>">Rating Tertinggi</a>
                <a href="<?= e(buildCatalogUrl(['sort' => 'terpopuler', 'page' => 1])) ?>" class="filter-pill <?= $sort === 'terpopuler' ? 'active' : '' ?>">Terpopuler</a>
            </div>
        </div>

        <div class="filter-bar mb-4">
            <a href="<?= e(buildCatalogUrl(['kategori' => 0, 'page' => 1])) ?>" class="filter-pill <?= $kategori === 0 ? 'active' : '' ?>">Semua Kategori</a>
            <?php foreach ($kategoriList as $kat): ?>
                <a href="<?= e(buildCatalogUrl(['kategori' => (int) $kat['id_kategori'], 'page' => 1])) ?>" class="filter-pill <?= $kategori === (int) $kat['id_kategori'] ? 'active' : '' ?>">
                    <?= e($kat['nama_kategori']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($bukuList)): ?>
            <div class="book-grid">
                <?php foreach ($bukuList as $buku): ?>
                    <?php
                        $rating = $buku['avg_rating'] ? $buku['avg_rating'] : '0.0';
                        $coverFile = trim((string) $buku['cover']);
                        $isEbook = $buku['tipe'] === 'ebook';
                    ?>
                    <article class="book-card">
                        <a href="detail.php?id=<?= (int) $buku['id_buku'] ?>">
                            <img
                                class="book-card-img"
                                src="assets/img/<?= e($coverFile) ?>"
                                alt="<?= e($buku['judul']) ?>"
                                onerror="this.src='assets/img/default.png'"
                            >
                        </a>
                        <div class="book-card-body">
                            <div class="flex-between mb-2">
                                <span class="badge badge-navy"><?= e($buku['nama_kategori']) ?></span>
                                <span class="badge <?= $isEbook ? 'badge-info' : 'badge-success' ?>">
                                    <?= $isEbook ? 'E-Book' : 'Fisik' ?>
                                </span>
                            </div>

                            <a href="detail.php?id=<?= (int) $buku['id_buku'] ?>" class="book-card-title" title="<?= e($buku['judul']) ?>">
                                <?= e($buku['judul']) ?>
                            </a>

                            <div class="text-xs text-muted mb-1"><?= e($buku['penulis'] ?: 'Anonim') ?></div>
                            <div class="text-xs text-muted mb-3">
                                Rating <?= e($rating) ?> &bull;
                                <?= $isEbook ? 'Baca Online' : ((int) $buku['stok'] > 0 ? 'Stok ' . (int) $buku['stok'] : 'Stok Habis') ?>
                            </div>

                            <div class="book-card-actions">
                                <a href="detail.php?id=<?= (int) $buku['id_buku'] ?>" class="btn btn-outline btn-sm">Detail</a>
                                <?php if ($isEbook): ?>
                                    <a href="<?= $isLoggedIn ? 'member/baca.php?id=' . (int) $buku['id_buku'] : 'login.php' ?>" class="btn btn-primary btn-sm">Baca</a>
                                <?php elseif ((int) $buku['stok'] > 0): ?>
                                    <a href="<?= $isLoggedIn ? 'api/pinjam.php?id=' . (int) $buku['id_buku'] : 'login.php' ?>" class="btn btn-success btn-sm">Pinjam</a>
                                <?php else: ?>
                                    <a href="<?= $isLoggedIn ? 'api/booking.php?aksi=buat&id=' . (int) $buku['id_buku'] : 'login.php' ?>" class="btn btn-warning btn-sm">Booking</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="card text-center" style="padding: 44px 20px;">
                <h3 class="mb-2">Buku Tidak Ditemukan</h3>
                <p class="text-muted text-small mb-3">Coba ubah kata kunci pencarian atau reset filter yang aktif.</p>
                <a href="index.php#katalog" class="btn btn-outline-navy btn-sm">Reset Filter</a>
            </div>
        <?php endif; ?>

        <?php if ($totalPages > 1): ?>
            <nav aria-label="Navigasi halaman katalog">
                <ul class="pagination">
                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= e(buildCatalogUrl(['page' => max(1, $page - 1)])) ?>">Sebelumnya</a>
                    </li>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                            <a class="page-link" href="<?= e(buildCatalogUrl(['page' => $p])) ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= e(buildCatalogUrl(['page' => min($totalPages, $page + 1)])) ?>">Berikutnya</a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </section>
</div>

<footer class="footer">
    <div class="container">&copy; <?= date('Y') ?> <strong>ePerpustakaan</strong>. Perpustakaan Digital.</div>
</footer>

<script src="assets/js/app.js"></script>
</body>
</html>
