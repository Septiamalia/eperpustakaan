<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekAdmin('../login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tambah'])) {
        $nama = trim($_POST['nama_kategori'] ?? '');
        if ($nama === '') {
            setFlash('danger', 'Nama kategori wajib diisi.');
        } else {
            $dup = dbFetchOne($conn, "SELECT id_kategori FROM kategori WHERE nama_kategori = ?", 's', [$nama]);
            if ($dup) {
                setFlash('warning', 'Kategori sudah ada.');
            } else {
                dbInsert($conn, "INSERT INTO kategori (nama_kategori) VALUES (?)", 's', [$nama]);
                setFlash('success', 'Kategori berhasil ditambahkan.');
            }
        }
        redirect('kategori.php');
    }

    if (isset($_POST['edit'])) {
        $id = (int) ($_POST['id_kategori'] ?? 0);
        $nama = trim($_POST['nama_kategori'] ?? '');
        if ($id > 0 && $nama !== '') {
            dbExecute($conn, "UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?", 'si', [$nama, $id]);
            setFlash('success', 'Kategori berhasil diperbarui.');
        }
        redirect('kategori.php');
    }

    if (isset($_POST['hapus'])) {
        $id = (int) ($_POST['id_kategori'] ?? 0);
        if ($id > 0) {
            dbExecute($conn, "DELETE FROM kategori WHERE id_kategori = ?", 'i', [$id]);
            setFlash('success', 'Kategori berhasil dihapus.');
        }
        redirect('kategori.php');
    }
}

$flash = getFlash();
$kategoriList = dbFetchAll(
    $conn,
    "SELECT k.id_kategori, k.nama_kategori, COUNT(b.id_buku) AS jumlah_buku
     FROM kategori k
     LEFT JOIN buku b ON k.id_kategori = b.id_kategori
     GROUP BY k.id_kategori
     ORDER BY k.nama_kategori ASC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori - ePerpustakaan</title>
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
        <h1 style="font-size: 1.4rem;">Manajemen Kategori</h1>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="admin-split-left">
        <div class="card">
            <h2 class="mb-3" style="font-size: 1.05rem;">Tambah Kategori</h2>
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Sains &amp; Sejarah" required>
                </div>
                <button type="submit" name="tambah" class="btn btn-primary btn-sm">Simpan</button>
            </form>
        </div>

        <div class="card">
            <h2 class="mb-3" style="font-size: 1.05rem;">Daftar Kategori (<?= count($kategoriList) ?>)</h2>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Buku</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kategoriList as $idx => $kat): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td class="fw-medium"><?= e($kat['nama_kategori']) ?></td>
                                <td><?= (int) $kat['jumlah_buku'] ?></td>
                                <td>
                                    <div class="flex-row">
                                        <button
                                            type="button"
                                            class="btn btn-outline-navy btn-sm btn-edit-kat"
                                            data-modal-target="editKatModal"
                                            data-id="<?= (int) $kat['id_kategori'] ?>"
                                            data-nama="<?= e($kat['nama_kategori']) ?>"
                                        >Edit</button>
                                        <form method="POST" onsubmit="return confirm('Hapus kategori ini? Buku di dalamnya akan menjadi tanpa kategori.')">
                                            <input type="hidden" name="id_kategori" value="<?= (int) $kat['id_kategori'] ?>">
                                            <button type="submit" name="hapus" class="btn btn-outline-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<div class="modal-backdrop" id="editKatModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="font-size: 1.1rem;">Edit Kategori</h3>
            <button type="button" class="modal-close" data-modal-close>&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="id_kategori" id="editKatId">
            <div class="form-group">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="nama_kategori" id="editKatNama" class="form-control" required>
            </div>
            <button type="submit" name="edit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
        </form>
    </div>
</div>

<script src="../assets/js/app.js"></script>
<script>
document.querySelectorAll('.btn-edit-kat').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('editKatId').value = this.dataset.id;
        document.getElementById('editKatNama').value = this.dataset.nama;
    });
});
</script>
</body>
</html>
