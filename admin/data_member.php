<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekAdmin('../login.php');

$memberList = dbFetchAll($conn, "SELECT id_user, nama, email, role FROM users WHERE role = 'member' ORDER BY id_user DESC");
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

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($memberList as $idx => $m): ?>
                        <tr>
                            <td class="small"><?= $idx + 1 ?></td>
                            <td class="small fw-medium"><?= e($m['nama']) ?></td>
                            <td class="small"><?= e($m['email']) ?></td>
                            <td><span class="badge bg-light text-primary"><?= e($m['role']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
