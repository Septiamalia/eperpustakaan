<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../assets/css/base.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="flex-between mb-4">
        <h1 style="font-size: 1.4rem;">Data Ulasan</h1>
        <a href="export_ulasan.php" target="_blank" class="btn btn-outline-navy btn-sm">Export PDF</a>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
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
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-medium"><?= e($u['nama']) ?></td>
                            <td><?= e($u['judul']) ?></td>
                            <td><span class="badge badge-navy"><?= (int) $u['rating'] ?>/5</span></td>
                            <td class="text-muted"><?= e($u['komentar']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
