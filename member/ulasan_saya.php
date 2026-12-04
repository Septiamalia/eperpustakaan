<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekMember('../login.php');

$idUser = (int) $_SESSION['id_user'];

$ulasanList = dbFetchAll(
    $conn,
    "SELECT b.id_buku, b.judul, u.rating, u.komentar
     FROM ulasan u
     JOIN buku b ON u.id_buku = b.id_buku
     WHERE u.id_user = ?
     ORDER BY u.id_ulasan DESC",
    'i',
    [$idUser]
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Saya - ePerpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../assets/css/base.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<div class="container page-section">
    <?php include 'includes/navbar.php'; ?>

    <div class="flex-between mb-4">
        <h1 style="font-size: 1.4rem;">Ulasan Saya</h1>
        <a href="dashboard.php" class="btn btn-outline btn-sm">Kembali</a>
    </div>

    <?php if (!empty($ulasanList)): ?>
        <div class="notif-list">
            <?php foreach ($ulasanList as $u): ?>
                <div class="card">
                    <div class="flex-between mb-2">
                        <h2 style="font-size: 1rem;"><?= e($u['judul']) ?></h2>
                        <span class="badge badge-navy">Rating <?= (int) $u['rating'] ?>/5</span>
                    </div>
                    <p class="text-muted text-small"><?= e($u['komentar']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card text-muted text-small" style="text-align:center; padding: 40px;">Anda belum menulis ulasan.</div>
    <?php endif; ?>
</div>
<script src="../assets/js/app.js"></script>
</body>
</html>
