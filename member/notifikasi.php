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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f4f7fe; color: #1f2937; }
        .notif-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 18px 20px;
        }
        .notif-unread {
            border-left: 4px solid #4e73df;
            background: #f8faff;
        }
    </style>
</head>
<body>
<div class="container py-4" style="max-width: 860px;">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Notifikasi</h1>
            <p class="text-muted small mb-0">Pemberitahuan peminjaman, booking, jatuh tempo, dan denda.</p>
        </div>
        <div class="d-flex gap-2">
            <?php if ($unreadCount > 0): ?>
                <form method="POST">
                    <button type="submit" name="baca_semua" class="btn btn-outline-primary btn-sm" style="border-radius: 10px;">Tandai Semua Dibaca</button>
                </form>
            <?php endif; ?>
            <a href="dashboard.php" class="btn btn-dark btn-sm" style="border-radius: 10px;">Kembali ke Dashboard</a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> rounded-4 small mb-4"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <?php if (!empty($notifList)): ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($notifList as $n): ?>
                <div class="notif-card <?= (int) $n['dibaca'] === 0 ? 'notif-unread' : '' ?>">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <strong class="small"><?= e($n['judul']) ?></strong>
                                <?php if ((int) $n['dibaca'] === 0): ?>
                                    <span class="badge bg-primary">Baru</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-muted small mb-1"><?= e($n['pesan']) ?></p>
                            <small class="text-muted" style="font-size: 11px;"><?= e($n['created_at']) ?></small>
                        </div>
                        <?php if ((int) $n['dibaca'] === 0): ?>
                            <form method="POST">
                                <input type="hidden" name="id_notifikasi" value="<?= (int) $n['id_notifikasi'] ?>">
                                <button type="submit" name="baca_satu" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px; white-space: nowrap;">Tandai Dibaca</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-4 p-5 text-center text-muted small">
            Belum ada notifikasi.
        </div>
    <?php endif; ?>
</div>
</body>
</html>
