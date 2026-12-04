<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekMember('../login.php');

$idUser = (int) $_SESSION['id_user'];

$favoritList = dbFetchAll(
    $conn,
    "SELECT b.id_buku, b.judul, b.tipe, b.tahun_terbit, b.cover
     FROM favorit f
     JOIN buku b ON f.id_buku = b.id_buku
     WHERE f.id_user = ?
     ORDER BY f.id_favorit DESC",
    'i',
    [$idUser]
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorit Saya - ePerpustakaan</title>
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

    <div class="flex-between mb-4">
        <h1 style="font-size: 1.4rem;">Buku Favorit Saya</h1>
        <a href="dashboard.php" class="btn btn-outline btn-sm">Kembali</a>
    </div>

    <?php if (!empty($favoritList)): ?>
        <div class="book-grid">
            <?php foreach ($favoritList as $data): ?>
                <article class="book-card">
                    <img
                        class="book-card-img"
                        src="../assets/img/<?= e(trim((string) $data['cover'])) ?>"
                        alt="<?= e($data['judul']) ?>"
                        onerror="this.src='../assets/img/default.png'"
                    >
                    <div class="book-card-body">
                        <div class="book-card-title"><?= e($data['judul']) ?></div>
                        <div class="text-xs text-muted mb-3">Tahun <?= e($data['tahun_terbit']) ?></div>
                        <div class="book-card-actions">
                            <a href="../detail.php?id=<?= (int) $data['id_buku'] ?>" class="btn btn-primary btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card text-muted text-small" style="text-align:center; padding: 40px;">Anda belum memiliki buku favorit.</div>
    <?php endif; ?>
</div>
<script src="../assets/js/app.js"></script>
</body>
</html>
