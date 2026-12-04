<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekAdmin('../login.php');
include '../config/functions.php';

cekAdmin('../login.php');

$id = (int) ($_GET['id'] ?? 0);
$data = dbFetchOne($conn, "SELECT * FROM buku WHERE id_buku = ?", 'i', [$id]);
if (!$data) {
    redirect('data_buku.php');
}

$kategoriList = dbFetchAll($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $judul = trim($_POST['judul'] ?? '');
    $tipe = ($_POST['tipe'] ?? 'fisik') === 'ebook' ? 'ebook' : 'fisik';
    $penulis = trim($_POST['penulis'] ?? '');
    $penerbit = trim($_POST['penerbit'] ?? '');
    $sinopsis = trim($_POST['sinopsis'] ?? '');
    $jumlahHalaman = max(0, (int) ($_POST['jumlah_halaman'] ?? 0));
    $tahun = trim($_POST['tahun'] ?? '');
    $stok = $tipe === 'fisik' ? max(0, (int) ($_POST['stok'] ?? 0)) : 0;
    $kategori = (int) ($_POST['kategori'] ?? 0);

    $coverName = $data['cover'];
    if (!empty($_FILES['cover']['name'])) {
        $coverName = time() . '_' . basename($_FILES['cover']['name']);
        move_uploaded_file($_FILES['cover']['tmp_name'], '../assets/img/' . $coverName);
    }

    $pdfName = $data['file_pdf'];
    if ($tipe === 'ebook') {
        if (!empty($_FILES['pdf']['name'])) {
            $pdfName = time() . '_' . basename($_FILES['pdf']['name']);
            move_uploaded_file($_FILES['pdf']['tmp_name'], '../assets/pdf/' . $pdfName);
        } elseif (trim((string) $pdfName) === '') {
            $error = 'File PDF wajib tersedia untuk buku bertipe E-Book.';
        }
    } else {
        $pdfName = '';
    }

    if ($error === '') {
        dbExecute(
            $conn,
            "UPDATE buku
             SET judul = ?, tipe = ?, penulis = ?, penerbit = ?, sinopsis = ?, jumlah_halaman = ?, tahun_terbit = ?, stok = ?, cover = ?, file_pdf = ?, id_kategori = ?
             WHERE id_buku = ?",
            'sssssisissii',
            [$judul, $tipe, $penulis, $penerbit, $sinopsis, $jumlahHalaman, $tahun, $stok, $coverName, $pdfName, $kategori, $id]
        );

        redirect('data_buku.php');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - ePerpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold mb-0">Edit Buku</h1>
        <a href="data_buku.php" class="btn btn-dark btn-sm" style="border-radius: 10px;">Kembali</a>
    </div>

    <div class="admin-card" style="max-width: 780px;">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger small"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3 mb-3">
                <div class="col-md-8">
                    <label class="form-label small fw-medium">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" value="<?= e($data['judul']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Tipe Buku</label>
                    <select name="tipe" id="tipeSelect" class="form-select" required>
                        <option value="ebook" <?= $data['tipe'] === 'ebook' ? 'selected' : '' ?>>E-Book</option>
                        <option value="fisik" <?= $data['tipe'] === 'fisik' ? 'selected' : '' ?>>Buku Fisik</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-medium">Penulis</label>
                    <input type="text" name="penulis" class="form-control" value="<?= e($data['penulis'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-medium">Penerbit</label>
                    <input type="text" name="penerbit" class="form-control" value="<?= e($data['penerbit'] ?? '') ?>" required>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label small fw-medium">Tahun Terbit</label>
                    <input type="number" name="tahun" class="form-control" value="<?= e($data['tahun_terbit']) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-medium">Jumlah Halaman</label>
                    <input type="number" name="jumlah_halaman" class="form-control" min="0" value="<?= (int) ($data['jumlah_halaman'] ?? 0) ?>" required>
                </div>
                <div class="col-md-3" id="stokGroup">
                    <label class="form-label small fw-medium">Stok Fisik</label>
                    <input type="number" name="stok" id="stokInput" class="form-control" min="0" value="<?= (int) $data['stok'] ?>">
                </div>
                <div class="col-md-3">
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

            <div class="mb-3">
                <label class="form-label small fw-medium">Sinopsis</label>
                <textarea name="sinopsis" class="form-control" rows="3" required><?= e($data['sinopsis'] ?? '') ?></textarea>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label small fw-medium">Ganti Cover (Opsional)</label>
                    <input type="file" name="cover" class="form-control" accept="image/*">
                </div>
                <div class="col-md-6" id="pdfGroup">
                    <label class="form-label small fw-medium">Ganti File PDF (Opsional)</label>
                    <input type="file" name="pdf" id="pdfInput" class="form-control" accept=".pdf">
                    <?php if (!empty($data['file_pdf'])): ?>
                        <small class="text-muted">Saat ini: <?= e($data['file_pdf']) ?></small>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" name="update" class="btn btn-primary px-4" style="border-radius: 10px;">Simpan Perubahan</button>
        </form>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tipeSelect = document.getElementById('tipeSelect');
    const stokGroup = document.getElementById('stokGroup');
    const stokInput = document.getElementById('stokInput');
    const pdfGroup = document.getElementById('pdfGroup');
    const pdfInput = document.getElementById('pdfInput');

    function syncFields() {
        const isEbook = tipeSelect.value === 'ebook';
        stokInput.disabled = isEbook;
        stokInput.required = !isEbook;
        stokGroup.style.opacity = isEbook ? '0.45' : '1';
        if (isEbook) {
            stokInput.value = 0;
        }

        pdfInput.disabled = !isEbook;
        pdfGroup.style.opacity = isEbook ? '1' : '0.45';
    }

    tipeSelect.addEventListener('change', syncFields);
    syncFields();
});
</script>
</body>
</html>

