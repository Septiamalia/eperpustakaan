<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekAdmin('../login.php');

$kategoriList = dbFetchAll($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $judul = trim($_POST['judul'] ?? '');
    $tahun = trim($_POST['tahun'] ?? '');
    $stok = max(0, (int) ($_POST['stok'] ?? 0));
    $kategori = (int) ($_POST['kategori'] ?? 0);

    $coverName = 'default.png';
    if (!empty($_FILES['cover']['name'])) {
        $coverName = time() . '_' . basename($_FILES['cover']['name']);
        move_uploaded_file($_FILES['cover']['tmp_name'], '../assets/img/' . $coverName);
    }

    $pdfName = '';
    if (!empty($_FILES['pdf']['name'])) {
        $pdfName = time() . '_' . basename($_FILES['pdf']['name']);
        move_uploaded_file($_FILES['pdf']['tmp_name'], '../assets/pdf/' . $pdfName);
    }

    dbInsert(
        $conn,
        "INSERT INTO buku (judul, tahun_terbit, stok, cover, file_pdf, id_kategori) VALUES (?, ?, ?, ?, ?, ?)",
        'ssissi',
        [$judul, $tahun, $stok, $coverName, $pdfName, $kategori]
    );

    redirect('data_buku.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold mb-0">Tambah Buku</h1>
        <a href="data_buku.php" class="btn btn-dark btn-sm" style="border-radius: 10px;">Kembali</a>
    </div>

    <div class="admin-card" style="max-width: 720px;">
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label small fw-medium">Judul Buku</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Tahun Terbit</label>
                    <input type="number" name="tahun" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Stok</label>
                    <input type="number" name="stok" class="form-control" min="0" value="10" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <?php foreach ($kategoriList as $kat): ?>
                            <option value="<?= (int) $kat['id_kategori'] ?>"><?= e($kat['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label small fw-medium">Cover Buku</label>
                    <input type="file" name="cover" class="form-control" accept="image/*">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-medium">File PDF</label>
                    <input type="file" name="pdf" class="form-control" accept=".pdf">
                </div>
            </div>
            <button type="submit" name="simpan" class="btn btn-primary px-4" style="border-radius: 10px;">Simpan Buku</button>
        </form>
    </div>
</main>
</body>
</html>
