<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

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
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - ePerpustakaan</title>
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
        <h1 style="font-size: 1.4rem;">Edit Buku</h1>
        <a href="data_buku.php" class="btn btn-outline btn-sm">Kembali</a>
    </div>

    <div class="card" style="max-width: 780px;">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" value="<?= e($data['judul']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Tipe Buku</label>
                    <select name="tipe" id="tipeSelect" class="form-select" required>
                        <option value="ebook" <?= $data['tipe'] === 'ebook' ? 'selected' : '' ?>>E-Book</option>
                        <option value="fisik" <?= $data['tipe'] === 'fisik' ? 'selected' : '' ?>>Buku Fisik</option>
                    </select>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" class="form-control" value="<?= e($data['penulis'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="penerbit" class="form-control" value="<?= e($data['penerbit'] ?? '') ?>" required>
                </div>
            </div>

            <div class="grid-4">
                <div class="form-group">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun" class="form-control" value="<?= e($data['tahun_terbit']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Halaman</label>
                    <input type="number" name="jumlah_halaman" class="form-control" min="0" value="<?= (int) ($data['jumlah_halaman'] ?? 0) ?>" required>
                </div>
                <div class="form-group" id="stokGroup">
                    <label class="form-label">Stok Fisik</label>
                    <input type="number" name="stok" id="stokInput" class="form-control" min="0" value="<?= (int) $data['stok'] ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <?php foreach ($kategoriList as $kat): ?>
                            <option value="<?= (int) $kat['id_kategori'] ?>" <?= (int) $kat['id_kategori'] === (int) $data['id_kategori'] ? 'selected' : '' ?>>
                                <?= e($kat['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Sinopsis</label>
                <textarea name="sinopsis" class="form-control" rows="3" required><?= e($data['sinopsis'] ?? '') ?></textarea>
            </div>

            <div class="grid-2 mb-4">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Ganti Cover (Opsional)</label>
                    <input type="file" name="cover" class="form-control" accept="image/*">
                </div>
                <div class="form-group" id="pdfGroup" style="margin-bottom:0;">
                    <label class="form-label">Ganti File PDF (Opsional)</label>
                    <input type="file" name="pdf" id="pdfInput" class="form-control" accept=".pdf">
                    <?php if (!empty($data['file_pdf'])): ?>
                        <div class="text-xs text-muted mt-2">Saat ini: <?= e($data['file_pdf']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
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
