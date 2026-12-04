<?php
include '../config/koneksi.php';
include '../config/functions.php';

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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f4f7fe; color: #1f2937; }
        .card-ulasan {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            background: #ffffff;
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold mb-0">Ulasan Saya</h1>
        <a href="dashboard.php" class="btn btn-dark btn-sm" style="border-radius: 10px;">Kembali</a>
    </div>

    <?php if (!empty($ulasanList)): ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($ulasanList as $u): ?>
                <div class="card card-ulasan p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0"><?= e($u['judul']) ?></h6>
                        <span class="badge bg-light text-dark">Rating <?= (int) $u['rating'] ?>/5</span>
                    </div>
                    <p class="text-muted small mb-0"><?= e($u['komentar']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-4 p-5 text-center text-muted">
            Anda belum menulis ulasan.
        </div>
    <?php endif; ?>
</div>
</body>
</html>
