<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekAdmin('../login.php');

$bukuList = dbFetchAll(
    $conn,
    "SELECT b.*, COALESCE(k.nama_kategori, 'Umum') AS nama_kategori
     FROM buku b
     LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
     ORDER BY b.id_buku DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - ePerpustakaan</title>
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
        <h1 style="font-size: 1.4rem;">Data Buku</h1>
        <a href="tambah_buku.php" class="btn btn-primary btn-sm">Tambah Buku</a>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Cover</th>
                        <th>Judul &amp; Penulis</th>
                        <th>Tipe</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bukuList as $idx => $b): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td>
                                <img
                                    src="../assets/img/<?= e(trim((string) $b['cover'])) ?>"
                                    alt="<?= e($b['judul']) ?>"
                                    class="book-thumb"
                                    onerror="this.src='../assets/img/default.png'"
                                >
                            </td>
                            <td>
                                <div class="fw-medium"><?= e($b['judul']) ?></div>
                                <div class="text-xs text-muted"><?= e($b['penulis'] ?: '-') ?></div>
                            </td>
                            <td>
                                <span class="badge <?= $b['tipe'] === 'ebook' ? 'badge-info' : 'badge-success' ?>">
                                    <?= $b['tipe'] === 'ebook' ? 'E-Book' : 'Fisik' ?>
                                </span>
                            </td>
                            <td><?= e($b['nama_kategori']) ?></td>
                            <td><?= e($b['tahun_terbit']) ?></td>
                            <td><?= $b['tipe'] === 'ebook' ? 'Unlimited' : (int) $b['stok'] ?></td>
                            <td>
                                <div class="flex-row">
                                    <a href="edit_buku.php?id=<?= (int) $b['id_buku'] ?>" class="btn btn-outline-navy btn-sm">Edit</a>
                                    <a href="hapus_buku.php?id=<?= (int) $b['id_buku'] ?>" onclick="return confirm('Hapus buku ini?')" class="btn btn-outline-danger btn-sm">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
