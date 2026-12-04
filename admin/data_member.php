<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekAdmin('../login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idUser = (int) ($_POST['id_user'] ?? 0);

    if ($idUser > 0 && isset($_POST['edit_member'])) {
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        if ($nama === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlash('danger', 'Nama dan email yang valid wajib diisi.');
        } else {
            $dup = dbFetchOne($conn, "SELECT id_user FROM users WHERE email = ? AND id_user <> ?", 'si', [$email, $idUser]);
            if ($dup) {
                setFlash('danger', 'Email sudah digunakan oleh pengguna lain.');
            } else {
                dbExecute($conn, "UPDATE users SET nama = ?, email = ? WHERE id_user = ? AND role = 'member'", 'ssi', [$nama, $email, $idUser]);
                setFlash('success', 'Data member berhasil diperbarui.');
            }
        }
        redirect('data_member.php');
    }

    if ($idUser > 0 && isset($_POST['toggle_status'])) {
        $statusBaru = ($_POST['status_baru'] ?? 'aktif') === 'nonaktif' ? 'nonaktif' : 'aktif';
        dbExecute($conn, "UPDATE users SET status = ? WHERE id_user = ? AND role = 'member'", 'si', [$statusBaru, $idUser]);
        setFlash('success', 'Status member berhasil diubah menjadi ' . $statusBaru . '.');
        redirect('data_member.php');
    }

    if ($idUser > 0 && isset($_POST['reset_password'])) {
        $passBaru = trim($_POST['password_baru'] ?? 'member123');
        if (strlen($passBaru) < 6) {
            setFlash('danger', 'Password baru minimal 6 karakter.');
        } else {
            $hash = password_hash($passBaru, PASSWORD_DEFAULT);
            dbExecute($conn, "UPDATE users SET password = ? WHERE id_user = ? AND role = 'member'", 'si', [$hash, $idUser]);
            setFlash('success', 'Password member berhasil direset.');
        }
        redirect('data_member.php');
    }

    if ($idUser > 0 && isset($_POST['hapus_member'])) {
        dbExecute($conn, "DELETE FROM users WHERE id_user = ? AND role = 'member'", 'i', [$idUser]);
        setFlash('success', 'Member dan seluruh data terkait berhasil dihapus.');
        redirect('data_member.php');
    }
}

$flash = getFlash();
$memberList = dbFetchAll($conn, "SELECT id_user, nama, email, role, status, created_at FROM users WHERE role = 'member' ORDER BY id_user DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Member - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold mb-0">Data Member</h1>
        <a href="export_member.php" target="_blank" class="btn btn-outline-primary btn-sm px-3" style="border-radius: 10px;">Export PDF</a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> rounded-4 small mb-4"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($memberList as $idx => $m): ?>
                        <?php $isAktif = ($m['status'] ?? 'aktif') === 'aktif'; ?>
                        <tr>
                            <td class="small"><?= $idx + 1 ?></td>
                            <td class="small fw-medium"><?= e($m['nama']) ?></td>
                            <td class="small"><?= e($m['email']) ?></td>
                            <td>
                                <?php if ($isAktif): ?>
                                    <span class="badge bg-success-subtle text-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <button
                                        type="button"
                                        class="btn btn-outline-primary btn-sm btn-edit-member"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editMemberModal"
                                        data-id="<?= (int) $m['id_user'] ?>"
                                        data-nama="<?= e($m['nama']) ?>"
                                        data-email="<?= e($m['email']) ?>"
                                    >Edit</button>

                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary btn-sm btn-reset-member"
                                        data-bs-toggle="modal"
                                        data-bs-target="#resetPassModal"
                                        data-id="<?= (int) $m['id_user'] ?>"
                                        data-nama="<?= e($m['nama']) ?>"
                                    >Reset Pass</button>

                                    <form method="POST">
                                        <input type="hidden" name="id_user" value="<?= (int) $m['id_user'] ?>">
                                        <input type="hidden" name="status_baru" value="<?= $isAktif ? 'nonaktif' : 'aktif' ?>">
                                        <button type="submit" name="toggle_status" class="btn btn-sm <?= $isAktif ? 'btn-outline-warning' : 'btn-outline-success' ?>">
                                            <?= $isAktif ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>

                                    <form method="POST" onsubmit="return confirm('Hapus member ini? Seluruh riwayat pinjam, booking, dan ulasannya ikut terhapus.')">
                                        <input type="hidden" name="id_user" value="<?= (int) $m['id_user'] ?>">
                                        <button type="submit" name="hapus_member" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<div class="modal fade" id="editMemberModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 18px; border: none;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id_user" id="editMemberId">
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Nama Lengkap</label>
                        <input type="text" name="nama" id="editMemberNama" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-medium">Email</label>
                        <input type="email" name="email" id="editMemberEmail" class="form-control" required>
                    </div>
                    <button type="submit" name="edit_member" class="btn btn-primary btn-sm px-4" style="border-radius: 10px;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="resetPassModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 18px; border: none;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Reset Password Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id_user" id="resetMemberId">
                    <p class="small text-muted mb-3">Reset password untuk: <strong id="resetMemberNama"></strong></p>
                    <div class="mb-4">
                        <label class="form-label small fw-medium">Password Baru</label>
                        <input type="text" name="password_baru" class="form-control" value="member123" minlength="6" required>
                    </div>
                    <button type="submit" name="reset_password" class="btn btn-primary btn-sm px-4" style="border-radius: 10px;">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.btn-edit-member').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('editMemberId').value = this.dataset.id;
        document.getElementById('editMemberNama').value = this.dataset.nama;
        document.getElementById('editMemberEmail').value = this.dataset.email;
    });
});
document.querySelectorAll('.btn-reset-member').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('resetMemberId').value = this.dataset.id;
        document.getElementById('resetMemberNama').textContent = this.dataset.nama;
    });
});
</script>
</body>
</html>
