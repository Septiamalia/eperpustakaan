<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekAdmin('../login.php');

$favoritList = dbFetchAll(
    $conn,
    "SELECT us.nama, b.judul, b.cover
     FROM favorit f
     JOIN users us ON f.id_user = us.id_user
     JOIN buku b ON f.id_buku = b.id_buku
     ORDER BY f.id_favorit DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Favorit - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold mb-0">Data Favorit</h1>
        <a href="export_favorit.php" target="_blank" class="btn btn-outline-primary btn-sm px-3" style="border-radius: 10px;">Export PDF</a>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Cover</th>
                        <th>Member</th>
                        <th>Judul Buku</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($favoritList as $idx => $f): ?>
                        <tr>
                            <td class="small"><?= $idx + 1 ?></td>
                            <td>
                                <img
                                    src="../assets/img/<?= e(trim((string) $f['cover'])) ?>"
                                    alt="<?= e($f['judul']) ?>"
                                    style="width: 40px; height: 54px; object-fit: cover; border-radius: 6px;"
                                    onerror="this.src='../assets/img/default.png'"
                                >
                            </td>
                            <td class="small fw-medium"><?= e($f['nama']) ?></td>
                            <td class="small"><?= e($f['judul']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
