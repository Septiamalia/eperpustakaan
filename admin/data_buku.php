<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekAdmin('../login.php');

$bukuList = dbFetchAll(
    $conn,
    "SELECT b.*, COALESCE(k.nama_kategori, 'Umum') AS nama_kategori
     FROM buku b
     LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
     ORDER BY b.id_buku DESC"
);
?>
include '../config/functions.php';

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
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold mb-0">Data Buku</h1>
        <a href="tambah_buku.php" class="btn btn-primary btn-sm px-3" style="border-radius: 10px;">Tambah Buku</a>
    </div>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold mb-0">Data Buku</h1>
        <a href="tambah_buku.php" class="btn btn-primary btn-sm px-3" style="border-radius: 10px;">Tambah Buku</a>
    </div>

    <div class="admin-card">
    <div class="admin-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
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
                            <td class="small"><?= $idx + 1 ?></td>
                            <td>
                                <img
                                    src="../assets/img/<?= e(trim((string) $b['cover'])) ?>"
                                    alt="<?= e($b['judul']) ?>"
                                    style="width: 44px; height: 60px; object-fit: cover; border-radius: 6px;"
                                    onerror="this.src='../assets/img/default.png'"
                                >
                            </td>
                            <td>
                                <div class="small fw-medium"><?= e($b['judul']) ?></div>
                                <div class="text-muted" style="font-size: 12px;"><?= e($b['penulis'] ?: '-') ?></div>
                            </td>
                            <td>
                                <?php if ($b['tipe'] === 'ebook'): ?>
                                    <span class="badge bg-primary-subtle text-primary">E-Book</span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success">Fisik</span>
                                <?php endif; ?>
                            </td>
                            <td class="small"><?= e($b['nama_kategori']) ?></td>
                            <td class="small"><?= e($b['tahun_terbit']) ?></td>
                            <td class="small">
                                <?= $b['tipe'] === 'ebook' ? 'Unlimited' : (int) $b['stok'] ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="edit_buku.php?id=<?= (int) $b['id_buku'] ?>" class="btn btn-outline-primary btn-sm">Edit</a>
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
</main>
</body>
</html>

