<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekAdmin('../login.php');

$totalBuku = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM buku")['total'] ?? 0);
$totalMember = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'member'")['total'] ?? 0);
$totalUlasan = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM ulasan")['total'] ?? 0);
$totalFavorit = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM favorit")['total'] ?? 0);

$bukuTerbaru = dbFetchAll(
    $conn,
    "SELECT b.id_buku, b.judul, b.tahun_terbit, b.stok, COALESCE(k.nama_kategori, 'Umum') AS nama_kategori
     FROM buku b
     LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
     ORDER BY b.id_buku DESC
     LIMIT 6"
);

$kategoriStats = dbFetchAll(
    $conn,
    "SELECT k.nama_kategori, COUNT(b.id_buku) AS jumlah
     FROM kategori k
     LEFT JOIN buku b ON k.id_kategori = b.id_kategori
     GROUP BY k.id_kategori
     ORDER BY jumlah DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Dashboard Admin</h1>
            <p class="text-muted small mb-0">Selamat datang, <?= e($_SESSION['nama'] ?? 'Admin') ?></p>
        </div>
        <a href="tambah_buku.php" class="btn btn-primary btn-sm px-3" style="border-radius: 10px;">Tambah Buku</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="admin-card text-center">
                <div class="h3 fw-bold text-primary mb-1"><?= $totalBuku ?></div>
                <div class="small text-muted">Total Buku</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="admin-card text-center">
                <div class="h3 fw-bold text-primary mb-1"><?= $totalMember ?></div>
                <div class="small text-muted">Total Member</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="admin-card text-center">
                <div class="h3 fw-bold text-primary mb-1"><?= $totalUlasan ?></div>
                <div class="small text-muted">Total Ulasan</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="admin-card text-center">
                <div class="h3 fw-bold text-primary mb-1"><?= $totalFavorit ?></div>
                <div class="small text-muted">Total Favorit</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card">
                <h2 class="h6 fw-bold mb-3">Buku Terbaru</h2>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Tahun</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bukuTerbaru as $b): ?>
                                <tr>
                                    <td class="small fw-medium"><?= e($b['judul']) ?></td>
                                    <td class="small"><?= e($b['nama_kategori']) ?></td>
                                    <td class="small"><?= e($b['tahun_terbit']) ?></td>
                                    <td class="small"><?= (int) $b['stok'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card">
                <h2 class="h6 fw-bold mb-3">Distribusi Kategori</h2>
                <ul class="list-group list-group-flush">
                    <?php foreach ($kategoriStats as $ks): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 small">
                            <span><?= e($ks['nama_kategori']) ?></span>
                            <span class="badge bg-primary rounded-pill"><?= (int) $ks['jumlah'] ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</main>
</body>
</html>
