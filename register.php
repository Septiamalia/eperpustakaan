<?php
include 'config/koneksi.php';
include 'config/functions.php';

if (isset($_SESSION['id_user']) && isset($_SESSION['role'])) {
    redirect($_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'member/dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $email === '' || $password === '') {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $existing = dbFetchOne($conn, "SELECT id_user FROM users WHERE email = ?", 's', [$email]);
        if ($existing) {
            $error = 'Email sudah terdaftar.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            dbInsert(
                $conn,
                "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'member')",
                'sss',
                [$nama, $email, $hashed]
            );
            $success = 'Pendaftaran berhasil. Silakan masuk menggunakan akun Anda.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - ePerpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/public.css">
</head>
<body class="auth-body">
<div class="auth-card">
    <div class="mb-4">
        <a href="index.php" class="navbar-brand">ePerpustakaan</a>
        <p class="text-muted text-small mt-2">Buat akun anggota baru untuk mengakses koleksi perpustakaan.</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success">
            <?= e($success) ?> <a href="login.php" class="fw-semibold">Masuk di sini</a>
        </div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="<?= e($_POST['nama'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="form-group mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" minlength="6" required>
        </div>
        <button type="submit" name="register" class="btn btn-primary btn-block">Daftar</button>
    </form>

    <div class="text-small text-muted mt-4" style="text-align: center;">
        Sudah punya akun? <a href="login.php" class="fw-semibold">Masuk</a>
    </div>
</div>
</body>
</html>
