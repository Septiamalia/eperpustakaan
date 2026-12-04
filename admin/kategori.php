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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold mb-0">Manajemen Kategori</h1>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> rounded-4 small mb-4"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="admin-card">
                <h2 class="h6 fw-bold mb-3">Tambah Kategori</h2>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Sains &amp; Sejarah" required>
                    </div>
                    <button type="submit" name="tambah" class="btn btn-primary btn-sm px-4" style="border-radius: 10px;">Simpan</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="admin-card">
                <h2 class="h6 fw-bold mb-3">Daftar Kategori (<?= count($kategoriList) ?>)</h2>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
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
                                    <td class="small"><?= $idx + 1 ?></td>
                                    <td class="small fw-medium"><?= e($kat['nama_kategori']) ?></td>
                                    <td class="small"><?= (int) $kat['jumlah_buku'] ?></td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button
                                                type="button"
                                                class="btn btn-outline-primary btn-sm btn-edit-kat"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editKatModal"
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
    </div>
</main>

<div class="modal fade" id="editKatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 18px; border: none;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id_kategori" id="editKatId">
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="editKatNama" class="form-control" required>
                    </div>
                    <button type="submit" name="edit" class="btn btn-primary btn-sm px-4" style="border-radius: 10px;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
