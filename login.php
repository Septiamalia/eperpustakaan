<?php
include 'config/koneksi.php';
include 'config/functions.php';

if (isset($_SESSION['id_user']) && isset($_SESSION['role'])) {
    redirect($_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'member/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } else {
        $user = dbFetchOne($conn, "SELECT id_user, nama, email, password, role, status FROM users WHERE email = ?", 's', [$email]);

        $valid = false;
        if ($user) {
            if (isPasswordHashed($user['password'])) {
                $valid = password_verify($password, $user['password']);
            } elseif (hash_equals($user['password'], $password)) {
                $valid = true;
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                dbExecute($conn, "UPDATE users SET password = ? WHERE id_user = ?", 'si', [$newHash, $user['id_user']]);
            }
        }

        if ($valid && ($user['status'] ?? 'aktif') !== 'aktif') {
            $error = 'Akun Anda sedang dinonaktifkan oleh admin.';
        } elseif ($valid) {
            session_regenerate_id(true);
            $_SESSION['id_user'] = (int) $user['id_user'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'member/dashboard.php');
        } else {
            $error = 'Email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - ePerpustakaan</title>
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
        <p class="text-muted text-small mt-2">Masuk ke akun Anda untuk mulai membaca dan meminjam buku.</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="form-group mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary btn-block">Masuk</button>
    </form>

    <div class="text-small text-muted mt-4" style="text-align: center;">
        Belum punya akun? <a href="register.php" class="fw-semibold">Daftar sekarang</a>
    </div>
</div>
</body>
</html>
