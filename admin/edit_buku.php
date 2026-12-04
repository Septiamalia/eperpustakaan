<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekAdmin('../login.php');

$id = (int) ($_GET['id'] ?? 0);
$data = dbFetchOne($conn, "SELECT * FROM buku WHERE id_buku = ?", 'i', [$id]);
if (!$data) {
    redirect('data_buku.php');
}

$kategoriList = dbFetchAll($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $judul = trim($_POST['judul'] ?? '');
    $tahun = trim($_POST['tahun'] ?? '');
    $stok = max(0, (int) ($_POST['stok'] ?? 0));
    $kategori = (int) ($_POST['kategori'] ?? 0);

    dbExecute(
        $conn,
        "UPDATE buku SET judul = ?, tahun_terbit = ?, stok = ?, id_kategori = ? WHERE id_buku = ?",
        'ssiii',
        [$judul, $tahun, $stok, $kategori, $id]
    );

    redirect('data_buku.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold mb-0">Edit Buku</h1>
        <a href="data_buku.php" class="btn btn-dark btn-sm" style="border-radius: 10px;">Kembali</a>
    </div>

    <div class="admin-card" style="max-width: 720px;">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-medium">Judul Buku</label>
                <input type="text" name="judul" class="form-control" value="<?= e($data['judul']) ?>" required>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Tahun Terbit</label>
                    <input type="number" name="tahun" class="form-control" value="<?= e($data['tahun_terbit']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Stok</label>
                    <input type="number" name="stok" class="form-control" min="0" value="<?= (int) $data['stok'] ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <?php foreach ($kategoriList as $kat): ?>
                            <option value="<?= (int) $kat['id_kategori'] ?>" <?= (int) $kat['id_kategori'] === (int) $data['id_kategori'] ? 'selected' : '' ?>>
                                <?= e($kat['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit" name="update" class="btn btn-primary px-4" style="border-radius: 10px;">Simpan Perubahan</button>
        </form>
    </div>
</main>
</body>
</html>
