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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            background: linear-gradient(135deg, #4e73df, #6c63ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .auth-card {
            width: 100%;
            max-width: 430px;
            background: #ffffff;
            padding: 36px;
            border-radius: 24px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.12);
        }
        .brand {
            font-size: 26px;
            font-weight: 700;
            color: #4e73df;
            text-decoration: none;
        }
        .form-control {
            border-radius: 12px;
            padding: 11px 14px;
            border-color: #e5e7eb;
        }
        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.15);
        }
        .btn-auth {
            background: #4e73df;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
        }
        .btn-auth:hover {
            background: #3b5ec9;
            color: #ffffff;
        }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="mb-4">
        <a href="index.php" class="brand">ePerpustakaan</a>
        <p class="text-muted small mb-0 mt-1">Buat akun anggota baru untuk mengakses koleksi perpustakaan.</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger py-2 small rounded-3"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success py-2 small rounded-3">
            <?= e($success) ?> <a href="login.php" class="fw-semibold">Masuk di sini</a>
        </div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="mb-3">
            <label class="form-label small fw-medium">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="<?= e($_POST['nama'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-medium">Email</label>
            <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-medium">Password</label>
            <input type="password" name="password" class="form-control" minlength="6" required>
        </div>
        <button type="submit" name="register" class="btn btn-auth w-100">Daftar</button>
    </form>

    <div class="text-center mt-4 small text-muted">
        Sudah punya akun? <a href="login.php" class="text-decoration-none fw-semibold">Masuk</a>
    </div>
</div>
</body>
</html>
