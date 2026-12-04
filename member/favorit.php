<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekMember('../login.php');

$idUser = (int) $_SESSION['id_user'];

$favoritList = dbFetchAll(
    $conn,
    "SELECT b.id_buku, b.judul, b.tahun_terbit, b.cover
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f4f7fe; color: #1f2937; }
        .card-book {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            background: #ffffff;
            height: 100%;
        }
        .card-book img {
            height: 210px;
            width: 100%;
            object-fit: contain;
            background: #f8fafc;
            padding: 12px;
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold mb-0">Buku Favorit Saya</h1>
        <a href="dashboard.php" class="btn btn-dark btn-sm" style="border-radius: 10px;">Kembali</a>
    </div>

    <?php if (!empty($favoritList)): ?>
        <div class="row g-4">
            <?php foreach ($favoritList as $data): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card card-book">
                        <img
                            src="../assets/img/<?= e(trim((string) $data['cover'])) ?>"
                            alt="<?= e($data['judul']) ?>"
                            onerror="this.src='../assets/img/default.png'"
                        >
                        <div class="card-body d-flex flex-column p-3">
                            <h6 class="fw-semibold mb-1"><?= e($data['judul']) ?></h6>
                            <small class="text-muted mb-3">Tahun <?= e($data['tahun_terbit']) ?></small>
                            <a href="baca.php?id=<?= (int) $data['id_buku'] ?>" class="btn btn-primary btn-sm mt-auto" style="border-radius: 10px;">Baca Buku</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-4 p-5 text-center text-muted">
            Anda belum memiliki buku favorit.
        </div>
    <?php endif; ?>
</div>
</body>
</html>
