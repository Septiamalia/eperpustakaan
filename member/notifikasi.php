<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekMember('../login.php');

$idUser = (int) $_SESSION['id_user'];
prosesBookingKedaluwarsa($conn);
cekPengingatJatuhTempo($conn, $idUser);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['baca_semua'])) {
        dbExecute($conn, "UPDATE notifikasi SET dibaca = 1 WHERE id_user = ? AND dibaca = 0", 'i', [$idUser]);
        setFlash('success', 'Semua notifikasi telah ditandai dibaca.');
        redirect('notifikasi.php');
    }
    if (isset($_POST['baca_satu'])) {
        $idNotif = (int) ($_POST['id_notifikasi'] ?? 0);
        if ($idNotif > 0) {
            dbExecute($conn, "UPDATE notifikasi SET dibaca = 1 WHERE id_notifikasi = ? AND id_user = ?", 'ii', [$idNotif, $idUser]);
        }
        redirect('notifikasi.php');
    }
}

$flash = getFlash();
$notifList = dbFetchAll(
    $conn,
    "SELECT * FROM notifikasi WHERE id_user = ? ORDER BY dibaca ASC, id_notifikasi DESC",
    'i',
    [$idUser]
);
$unreadCount = hitungNotifikasiBelumDibaca($conn, $idUser);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - ePerpustakaan</title>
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
            <h1 style="font-size: 1.4rem;">Notifikasi</h1>
            <p class="text-muted text-small">Pemberitahuan peminjaman, booking, jatuh tempo, dan denda.</p>
        </div>
        <div class="flex-row">
            <?php if ($unreadCount > 0): ?>
                <form method="POST">
                    <button type="submit" name="baca_semua" class="btn btn-outline-navy btn-sm">Tandai Semua Dibaca</button>
                </form>
            <?php endif; ?>
            <a href="dashboard.php" class="btn btn-outline btn-sm">Kembali</a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <?php if (!empty($notifList)): ?>
        <div class="notif-list">
            <?php foreach ($notifList as $n): ?>
                <div class="notif-card <?= (int) $n['dibaca'] === 0 ? 'notif-unread' : '' ?>">
                    <div class="flex-between">
                        <div>
                            <div class="flex-row mb-1">
                                <strong class="text-small"><?= e($n['judul']) ?></strong>
                                <?php if ((int) $n['dibaca'] === 0): ?>
                                    <span class="badge badge-navy">Baru</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-muted text-small mb-1"><?= e($n['pesan']) ?></p>
                            <div class="text-xs text-muted"><?= e($n['created_at']) ?></div>
                        </div>
                        <?php if ((int) $n['dibaca'] === 0): ?>
                            <form method="POST">
                                <input type="hidden" name="id_notifikasi" value="<?= (int) $n['id_notifikasi'] ?>">
                                <button type="submit" name="baca_satu" class="btn btn-outline btn-sm">Tandai Dibaca</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card text-muted text-small" style="text-align:center; padding: 40px;">Belum ada notifikasi.</div>
    <?php endif; ?>
</div>
<script src="../assets/js/app.js"></script>
</body>
</html>
