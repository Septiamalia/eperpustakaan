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
        <h1 style="font-size: 1.4rem;">Data Member</h1>
        <a href="export_member.php" target="_blank" class="btn btn-outline-navy btn-sm">Export PDF</a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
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
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-medium"><?= e($m['nama']) ?></td>
                            <td><?= e($m['email']) ?></td>
                            <td>
                                <?php if ($isAktif): ?>
                                    <span class="badge badge-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="flex-row">
                                    <button
                                        type="button"
                                        class="btn btn-outline-navy btn-sm btn-edit-member"
                                        data-modal-target="editMemberModal"
                                        data-id="<?= (int) $m['id_user'] ?>"
                                        data-nama="<?= e($m['nama']) ?>"
                                        data-email="<?= e($m['email']) ?>"
                                    >Edit</button>

                                    <button
                                        type="button"
                                        class="btn btn-outline btn-sm btn-reset-member"
                                        data-modal-target="resetPassModal"
                                        data-id="<?= (int) $m['id_user'] ?>"
                                        data-nama="<?= e($m['nama']) ?>"
                                    >Reset Pass</button>

                                    <form method="POST">
                                        <input type="hidden" name="id_user" value="<?= (int) $m['id_user'] ?>">
                                        <input type="hidden" name="status_baru" value="<?= $isAktif ? 'nonaktif' : 'aktif' ?>">
                                        <button type="submit" name="toggle_status" class="btn btn-sm <?= $isAktif ? 'btn-warning' : 'btn-success' ?>">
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

<div class="modal-backdrop" id="editMemberModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="font-size: 1.1rem;">Edit Member</h3>
            <button type="button" class="modal-close" data-modal-close>&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="id_user" id="editMemberId">
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" id="editMemberNama" class="form-control" required>
            </div>
            <div class="form-group mb-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="editMemberEmail" class="form-control" required>
            </div>
            <button type="submit" name="edit_member" class="btn btn-primary btn-sm">Simpan</button>
        </form>
    </div>
</div>

<div class="modal-backdrop" id="resetPassModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="font-size: 1.1rem;">Reset Password Member</h3>
            <button type="button" class="modal-close" data-modal-close>&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="id_user" id="resetMemberId">
            <p class="text-small text-muted mb-3">Reset password untuk: <strong id="resetMemberNama"></strong></p>
            <div class="form-group mb-4">
                <label class="form-label">Password Baru</label>
                <input type="text" name="password_baru" class="form-control" value="member123" minlength="6" required>
            </div>
            <button type="submit" name="reset_password" class="btn btn-primary btn-sm">Reset Password</button>
        </form>
    </div>
</div>

<script src="../assets/js/app.js"></script>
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
