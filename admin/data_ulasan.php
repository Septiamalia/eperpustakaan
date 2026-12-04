<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekAdmin('../login.php');

$ulasanList = dbFetchAll(
    $conn,
    "SELECT u.id_ulasan, u.rating, u.komentar, us.nama, b.judul
     FROM ulasan u
     JOIN users us ON u.id_user = us.id_user
     JOIN buku b ON u.id_buku = b.id_buku
     ORDER BY u.id_ulasan DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Ulasan - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold mb-0">Data Ulasan</h1>
        <a href="export_ulasan.php" target="_blank" class="btn btn-outline-primary btn-sm px-3" style="border-radius: 10px;">Export PDF</a>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Member</th>
                        <th>Buku</th>
                        <th>Rating</th>
                        <th>Komentar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ulasanList as $idx => $u): ?>
                        <tr>
                            <td class="small"><?= $idx + 1 ?></td>
                            <td class="small fw-medium"><?= e($u['nama']) ?></td>
                            <td class="small"><?= e($u['judul']) ?></td>
                            <td class="small"><?= (int) $u['rating'] ?>/5</td>
                            <td class="small text-muted"><?= e($u['komentar']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
