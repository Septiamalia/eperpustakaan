<?php
include_once 'config/koneksi.php';
include_once 'config/functions.php';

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
        .detail-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }
        .cover-wrap {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
        }
        .cover-wrap img {
            max-height: 360px;
            width: 100%;
            object-fit: contain;
            border-radius: 10px;
        }
        .badge-kategori {
            background: #eef2ff;
            color: #4e73df;
            font-weight: 500;
            font-size: 12px;
            border-radius: 8px;
            padding: 5px 12px;
        }
        .badge-ebook {
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 600;
            font-size: 12px;
            border-radius: 8px;
            padding: 5px 12px;
        }
        .badge-fisik {
            background: #dcfce7;
            color: #15803d;
            font-weight: 600;
            font-size: 12px;
            border-radius: 8px;
            padding: 5px 12px;
        }
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
            background: #f8fafc;
            border-radius: 14px;
            padding: 16px;
        }
        .meta-label { font-size: 11px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.4px; }
        .meta-value { font-size: 14px; font-weight: 600; color: #111827; }
    </style>
</head>
<body>
<div class="container py-4">
    <nav class="navbar-custom d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <a href="index.php" class="logo">ePerpustakaan</a>
        <div class="d-flex align-items-center gap-2">
            <a href="index.php" class="btn btn-outline-secondary btn-sm" style="border-radius: 10px;">Katalog</a>
            <?php if ($isLoggedIn): ?>
                <a href="<?= e($dashboardUrl) ?>" class="btn btn-primary btn-sm" style="border-radius: 10px;">Dashboard</a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm" style="border-radius: 10px;">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-primary btn-sm" style="border-radius: 10px;">Masuk</a>
                <a href="register.php" class="btn btn-primary btn-sm" style="border-radius: 10px;">Daftar</a>
            <?php endif; ?>
        </div>
    </nav>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> rounded-4 mb-4 small"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="detail-card mb-4">
        <div class="row g-4 align-items-start">
            <div class="col-md-4">
                <div class="cover-wrap">
                    <img
                        src="assets/img/<?= e(trim((string) $buku['cover'])) ?>"
                        alt="<?= e($buku['judul']) ?>"
                        onerror="this.src='assets/img/default.png'"
                    >
                </div>
            </div>

            <div class="col-md-8">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge-kategori"><?= e($buku['nama_kategori']) ?></span>
                    <span class="<?= $isEbook ? 'badge-ebook' : 'badge-fisik' ?>">
                        <?= $isEbook ? 'E-Book' : 'Buku Fisik' ?>
                    </span>
                </div>

                <h1 class="h3 fw-bold mb-2"><?= e($buku['judul']) ?></h1>
                <p class="text-muted small mb-4">
                    Oleh <strong><?= e($buku['penulis'] ?: 'Anonim') ?></strong> &bull;
                    Rating <strong><?= e($ratingText) ?>/5</strong> (<?= (int) $buku['total_ulasan'] ?> ulasan)
                </p>

                <div class="meta-grid mb-4">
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
                    <h2 class="h6 fw-bold mb-2">Sinopsis</h2>
                    <p class="text-muted small mb-0" style="line-height: 1.7;">
                        <?= nl2br(e($buku['sinopsis'] ?: 'Belum ada sinopsis untuk buku ini.')) ?>
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <?php if (!$isLoggedIn): ?>
                        <a href="login.php" class="btn btn-primary px-4" style="border-radius: 10px;">
                            <?= $isEbook ? 'Masuk untuk Membaca' : 'Masuk untuk Meminjam / Booking' ?>
                        </a>
                    <?php else: ?>
                        <?php if ($isEbook): ?>
                            <a href="member/baca.php?id=<?= $id ?>" class="btn btn-primary px-4" style="border-radius: 10px;">Baca Online</a>
                        <?php elseif ((int) $buku['stok'] > 0): ?>
                            <a href="api/pinjam.php?id=<?= $id ?>" class="btn btn-success px-4" style="border-radius: 10px;">Pinjam Langsung</a>
                            <a href="api/booking.php?aksi=buat&id=<?= $id ?>" class="btn btn-outline-primary px-4" style="border-radius: 10px;">Booking Ambil</a>
                        <?php else: ?>
                            <a href="api/booking.php?aksi=buat&id=<?= $id ?>" class="btn btn-warning text-dark px-4" style="border-radius: 10px;">Booking Antrian</a>
                        <?php endif; ?>

                        <button type="button" id="btnFavorit" onclick="toggleFavorit(<?= $id ?>)" class="btn <?= $isFavorit ? 'btn-dark' : 'btn-outline-secondary' ?> px-4" style="border-radius: 10px;">
                            <?= $isFavorit ? 'Sudah di Favorit' : 'Tambah ke Favorit' ?>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="detail-card">
        <h2 class="h5 fw-bold mb-4">Ulasan Pembaca (<?= count($ulasanList) ?>)</h2>

        <?php if ($isLoggedIn): ?>
            <?php if ($canReview && !$hasReviewed): ?>
                <form action="api/ulasan.php" method="POST" class="mb-4 pb-4 border-bottom">
                    <input type="hidden" name="id_buku" value="<?= $id ?>">
                    <input type="hidden" name="redirect_to" value="detail">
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
                            <label class="form-label small fw-medium">Tulis Ulasan</label>
                            <input type="text" name="komentar" class="form-control" placeholder="Bagikan pendapat Anda tentang buku ini..." required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm mt-3 px-4" style="border-radius: 10px;">Kirim Ulasan</button>
                </form>
            <?php elseif ($hasReviewed): ?>
                <div class="alert alert-light border small rounded-3 mb-4">Anda sudah memberikan ulasan untuk buku ini.</div>
            <?php else: ?>
                <div class="alert alert-light border small rounded-3 mb-4">
                    <?= $isEbook
                        ? 'Baca e-book ini terlebih dahulu untuk dapat menulis ulasan.'
                        : 'Ulasan hanya dapat ditulis setelah Anda meminjam dan mengembalikan buku fisik ini.' ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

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
            btn.classList.remove('btn-outline-secondary');
            btn.classList.add('btn-dark');
            btn.textContent = 'Sudah di Favorit';
        }
    });
}
</script>
</body>
</html>
