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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../assets/css/base.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<div class="container page-section">
    <?php include 'includes/navbar.php'; ?>

    <div class="flex-between mb-4">
        <div>
            <h1 style="font-size: 1.4rem;">Profil Saya</h1>
            <p class="text-muted text-small">Kelola informasi akun dan keamanan password Anda.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline btn-sm">Kembali</a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="grid-2">
        <div class="card">
            <h2 class="mb-3" style="font-size: 1.05rem;">Informasi Akun</h2>
            <div class="flex-row mb-4">
                <img src="<?= e($fotoPath) ?>" alt="Foto Profil" class="avatar-preview" onerror="this.src='../assets/img/default.png'">
                <div>
                    <div class="fw-semibold"><?= e($user['nama']) ?></div>
                    <div class="text-small text-muted"><?= e($user['email']) ?></div>
                </div>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= e($user['nama']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required>
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Foto Profil (Opsional)</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>
                <button type="submit" name="simpan_profil" class="btn btn-primary btn-sm">Simpan Profil</button>
            </form>
        </div>

        <div class="card">
            <h2 class="mb-3" style="font-size: 1.05rem;">Ganti Password</h2>
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Password Lama</label>
                    <input type="password" name="password_lama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password_baru" class="form-control" minlength="6" required>
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="konfirmasi_password" class="form-control" minlength="6" required>
                </div>
                <button type="submit" name="ganti_password" class="btn btn-outline-navy btn-sm">Ubah Password</button>
            </form>
        </div>
    </div>
</div>
<script src="../assets/js/app.js"></script>
</body>
</html>
