<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekMember('../login.php');

$idUser = (int) $_SESSION['id_user'];
$user = dbFetchOne($conn, "SELECT id_user, nama, email, password, foto FROM users WHERE id_user = ?", 'i', [$idUser]);
if (!$user) {
    redirect('../logout.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_profil'])) {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nama === '' || $email === '') {
        setFlash('danger', 'Nama dan email wajib diisi.');
        redirect('profil.php');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlash('danger', 'Format email tidak valid.');
        redirect('profil.php');
    }

    $dup = dbFetchOne($conn, "SELECT id_user FROM users WHERE email = ? AND id_user <> ?", 'si', [$email, $idUser]);
    if ($dup) {
        setFlash('danger', 'Email sudah digunakan oleh akun lain.');
        redirect('profil.php');
    }

    $fotoName = $user['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowed, true)) {
            setFlash('danger', 'Format foto harus JPG, JPEG, PNG, atau WEBP.');
            redirect('profil.php');
        }
        $uploadDir = '../assets/img/profile/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fotoName = 'user_' . $idUser . '_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $fotoName);
    }

    dbExecute(
        $conn,
        "UPDATE users SET nama = ?, email = ?, foto = ? WHERE id_user = ?",
        'sssi',
        [$nama, $email, $fotoName, $idUser]
    );
    $_SESSION['nama'] = $nama;
    setFlash('success', 'Profil berhasil diperbarui.');
    redirect('profil.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ganti_password'])) {
    $passLama = $_POST['password_lama'] ?? '';
    $passBaru = $_POST['password_baru'] ?? '';
    $passKonfirmasi = $_POST['konfirmasi_password'] ?? '';

    if ($passLama === '' || $passBaru === '' || $passKonfirmasi === '') {
        setFlash('danger', 'Semua field password wajib diisi.');
        redirect('profil.php');
    }
    if (!password_verify($passLama, $user['password'])) {
        setFlash('danger', 'Password lama tidak sesuai.');
        redirect('profil.php');
    }
    if (strlen($passBaru) < 6) {
        setFlash('danger', 'Password baru minimal 6 karakter.');
        redirect('profil.php');
    }
    if ($passBaru !== $passKonfirmasi) {
        setFlash('danger', 'Konfirmasi password baru tidak cocok.');
        redirect('profil.php');
    }

    $newHash = password_hash($passBaru, PASSWORD_DEFAULT);
    dbExecute($conn, "UPDATE users SET password = ? WHERE id_user = ?", 'si', [$newHash, $idUser]);
    setFlash('success', 'Password berhasil diubah.');
    redirect('profil.php');
}

$flash = getFlash();
$fotoPath = !empty($user['foto']) ? '../assets/img/profile/' . $user['foto'] : '../assets/img/default.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f4f7fe; color: #1f2937; }
        .card-panel {
            background: #ffffff;
            border: none;
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            padding: 24px;
        }
        .avatar-preview {
            width: 88px;
            height: 88px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #eef2ff;
        }
    </style>
</head>
<body>
<div class="container py-4" style="max-width: 920px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Profil Saya</h1>
            <p class="text-muted small mb-0">Kelola informasi akun dan keamanan password Anda.</p>
        </div>
        <a href="dashboard.php" class="btn btn-dark btn-sm" style="border-radius: 10px;">Kembali ke Dashboard</a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> rounded-4 small mb-4"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card-panel h-100">
                <h2 class="h6 fw-bold mb-3">Informasi Akun</h2>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <img src="<?= e($fotoPath) ?>" alt="Foto Profil" class="avatar-preview" onerror="this.src='../assets/img/default.png'">
                    <div>
                        <div class="fw-semibold"><?= e($user['nama']) ?></div>
                        <div class="text-muted small"><?= e($user['email']) ?></div>
                    </div>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= e($user['nama']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-medium">Foto Profil (Opsional)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" name="simpan_profil" class="btn btn-primary px-4" style="border-radius: 10px;">Simpan Profil</button>
                </form>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card-panel h-100">
                <h2 class="h6 fw-bold mb-3">Ganti Password</h2>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Password Lama</label>
                        <input type="password" name="password_lama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Password Baru</label>
                        <input type="password" name="password_baru" class="form-control" minlength="6" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-medium">Konfirmasi Password Baru</label>
                        <input type="password" name="konfirmasi_password" class="form-control" minlength="6" required>
                    </div>
                    <button type="submit" name="ganti_password" class="btn btn-outline-primary px-4" style="border-radius: 10px;">Ubah Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
