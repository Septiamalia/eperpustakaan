<?php
include_once 'config/koneksi.php';
include_once 'config/functions.php';
sendNoCacheHeaders();

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect('index.php');
}

$buku = dbFetchOne(
    $conn,
    "SELECT b.*, COALESCE(k.nama_kategori, 'Umum') AS nama_kategori,
            ROUND(AVG(u.rating), 1) AS avg_rating,
            COUNT(u.id_ulasan) AS total_ulasan
     FROM buku b
     LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
     LEFT JOIN ulasan u ON b.id_buku = u.id_buku
     WHERE b.id_buku = ?
     GROUP BY b.id_buku",
    'i',
    [$id]
);

if (!$buku) {
    redirect('index.php');
}

$isLoggedIn = isset($_SESSION['id_user']) && isset($_SESSION['role']);
$idUser = $isLoggedIn ? (int) $_SESSION['id_user'] : 0;
$role = $isLoggedIn ? $_SESSION['role'] : null;
$dashboardUrl = ($role === 'admin') ? 'admin/dashboard.php' : 'member/dashboard.php';
$isEbook = $buku['tipe'] === 'ebook';

$isFavorit = false;
$canReview = false;
$hasReviewed = false;

if ($isLoggedIn) {
    $favRow = dbFetchOne($conn, "SELECT id_favorit FROM favorit WHERE id_user = ? AND id_buku = ?", 'ii', [$idUser, $id]);
    $isFavorit = (bool) $favRow;

    if ($isEbook) {
        $readRow = dbFetchOne($conn, "SELECT id_riwayat FROM riwayat_baca WHERE id_user = ? AND id_buku = ?", 'ii', [$idUser, $id]);
        $canReview = (bool) $readRow;
    } else {
        $borrowRow = dbFetchOne(
            $conn,
            "SELECT id_peminjaman FROM peminjaman WHERE id_user = ? AND id_buku = ? AND status = 'dikembalikan'",
            'ii',
            [$idUser, $id]
        );
        $canReview = (bool) $borrowRow;
    }

    $revRow = dbFetchOne($conn, "SELECT id_ulasan FROM ulasan WHERE id_user = ? AND id_buku = ?", 'ii', [$idUser, $id]);
    $hasReviewed = (bool) $revRow;
}

$ulasanList = dbFetchAll(
    $conn,
    "SELECT u.rating, u.komentar, u.created_at, us.nama
     FROM ulasan u
     JOIN users us ON u.id_user = us.id_user
     WHERE u.id_buku = ?
     ORDER BY u.id_ulasan DESC",
    'i',
    [$id]
);

$flash = getFlash();
$ratingText = $buku['avg_rating'] !== null ? $buku['avg_rating'] : '0.0';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($buku['judul']) ?> - ePerpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/public.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
<div class="container page-section">
    <nav class="navbar">
        <a href="index.php" class="navbar-brand"><i class="fa-solid fa-book-open"></i> ePerpustakaan</a>
        <div class="nav-actions">
            <a href="index.php" class="btn btn-outline btn-sm"><i class="fa-solid fa-arrow-left"></i> Katalog</a>
            <?php if ($isLoggedIn): ?>
                <a href="<?= e($dashboardUrl) ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-gauge"></i> Dashboard</a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-navy btn-sm">Masuk</a>
                <a href="register.php" class="btn btn-primary btn-sm">Daftar</a>
            <?php endif; ?>
        </div>
    </nav>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="detail-layout">
            <div class="detail-cover-box">
                <img
                    src="assets/img/<?= e(trim((string) $buku['cover'])) ?>"
                    alt="<?= e($buku['judul']) ?>"
                    onerror="this.src='assets/img/default.png'"
                >
            </div>

            <div>
                <div class="flex-row mb-2">
                    <span class="badge badge-navy"><?= e($buku['nama_kategori']) ?></span>
                    <span class="badge <?= $isEbook ? 'badge-info' : 'badge-success' ?>">
                        <?= $isEbook ? 'E-Book' : 'Buku Fisik' ?>
                    </span>
                </div>

                <h1 class="mb-1" style="font-size: 1.65rem;"><?= e($buku['judul']) ?></h1>
                <p class="text-muted text-small mb-3">
                    Oleh <strong><?= e($buku['penulis'] ?: 'Anonim') ?></strong> &bull;
                    Rating <strong><?= e($ratingText) ?>/5</strong> (<?= (int) $buku['total_ulasan'] ?> ulasan)
                </p>

                <div class="meta-grid">
                    <div>
                        <div class="meta-label">Penerbit</div>
                        <div class="meta-value"><?= e($buku['penerbit'] ?: '-') ?></div>
                    </div>
                    <div>
                        <div class="meta-label">Tahun Terbit</div>
                        <div class="meta-value"><?= e($buku['tahun_terbit']) ?></div>
                    </div>
                    <div>
                        <div class="meta-label">Jumlah Halaman</div>
                        <div class="meta-value"><?= (int) ($buku['jumlah_halaman'] ?? 0) ?> hlm</div>
                    </div>
                    <div>
                        <div class="meta-label">Ketersediaan</div>
                        <div class="meta-value">
                            <?= $isEbook ? 'Akses Online Unlimited' : ((int) $buku['stok'] > 0 ? (int) $buku['stok'] . ' eksemplar' : 'Stok Habis') ?>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h2 class="mb-1" style="font-size: 1rem;">Sinopsis</h2>
                    <p class="text-muted text-small">
                        <?= nl2br(e($buku['sinopsis'] ?: 'Belum ada sinopsis untuk buku ini.')) ?>
                    </p>
                </div>

                <div class="flex-row">
                    <?php if (!$isLoggedIn): ?>
                        <a href="login.php" class="btn btn-primary">
                            <?= $isEbook ? 'Masuk untuk Membaca' : 'Masuk untuk Meminjam / Booking' ?>
                        </a>
                    <?php else: ?>
                        <?php if ($isEbook): ?>
                            <a href="member/baca.php?id=<?= $id ?>" class="btn btn-primary"><i class="fa-solid fa-book-open-reader"></i> Baca Online</a>
                        <?php elseif ((int) $buku['stok'] > 0): ?>
                            <a href="api/pinjam.php?id=<?= $id ?>" class="btn btn-success"><i class="fa-solid fa-book"></i> Pinjam Langsung</a>
                            <a href="api/booking.php?aksi=buat&id=<?= $id ?>" class="btn btn-outline-navy"><i class="fa-solid fa-bookmark"></i> Booking Ambil</a>
                        <?php else: ?>
                            <a href="api/booking.php?aksi=buat&id=<?= $id ?>" class="btn btn-warning"><i class="fa-solid fa-clock"></i> Booking Antrian</a>
                        <?php endif; ?>

                        <button type="button" id="btnFavorit" onclick="toggleFavorit(<?= $id ?>)" class="btn <?= $isFavorit ? 'btn-primary' : 'btn-outline' ?>">
                            <i class="fa-solid fa-heart"></i> <?= $isFavorit ? 'Sudah di Favorit' : 'Tambah ke Favorit' ?>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <h2 class="mb-3" style="font-size: 1.15rem;">Ulasan Pembaca (<?= count($ulasanList) ?>)</h2>

        <?php if ($isLoggedIn): ?>
            <?php if ($canReview && !$hasReviewed): ?>
                <form action="api/ulasan.php" method="POST" class="mb-4" style="padding-bottom: 18px; border-bottom: 1px solid var(--border);">
                    <input type="hidden" name="id_buku" value="<?= $id ?>">
                    <input type="hidden" name="redirect_to" value="detail">
                    <div class="grid-2 mb-3">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">Rating</label>
                            <select name="rating" class="form-select" required>
                                <option value="5">5 - Sangat Bagus</option>
                                <option value="4">4 - Bagus</option>
                                <option value="3">3 - Cukup</option>
                                <option value="2">2 - Kurang</option>
                                <option value="1">1 - Buruk</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">Tulis Ulasan</label>
                            <input type="text" name="komentar" class="form-control" placeholder="Bagikan pendapat Anda..." required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Kirim Ulasan</button>
                </form>
            <?php elseif ($hasReviewed): ?>
                <div class="alert alert-info">Anda sudah memberikan ulasan untuk buku ini.</div>
            <?php else: ?>
                <div class="alert alert-info">
                    <?= $isEbook
                        ? 'Baca e-book ini terlebih dahulu untuk dapat menulis ulasan.'
                        : 'Ulasan hanya dapat ditulis setelah Anda meminjam dan mengembalikan buku fisik ini.' ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (!empty($ulasanList)): ?>
            <div>
                <?php foreach ($ulasanList as $u): ?>
                    <div class="review-item">
                        <div class="flex-between mb-1">
                            <strong class="text-small"><?= e($u['nama']) ?></strong>
                            <span class="badge badge-navy">Rating <?= (int) $u['rating'] ?>/5</span>
                        </div>
                        <p class="text-muted text-small"><?= e($u['komentar']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-muted text-small">Belum ada ulasan untuk buku ini.</p>
        <?php endif; ?>
    </div>
</div>

<script>
function toggleFavorit(idBuku) {
    fetch('api/favorit.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_buku=' + encodeURIComponent(idBuku)
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);
        const btn = document.getElementById('btnFavorit');
        if (btn) {
            btn.className = 'btn btn-primary';
            btn.textContent = 'Sudah di Favorit';
        }
    });
}
</script>
<script src="assets/js/app.js"></script>
</body>
</html>
