<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekAdmin('../login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $dendaPerHari = max(0, (int) ($_POST['denda_per_hari'] ?? 1000));
    $lamaPinjam = max(1, (int) ($_POST['lama_pinjam'] ?? 7));
    $batasBooking = max(1, (int) ($_POST['batas_booking_jam'] ?? 24));

    $pairs = [
        'denda_per_hari' => (string) $dendaPerHari,
        'lama_pinjam' => (string) $lamaPinjam,
        'batas_booking_jam' => (string) $batasBooking,
    ];

    foreach ($pairs as $k => $v) {
        dbExecute(
            $conn,
            "INSERT INTO pengaturan (kunci, nilai) VALUES (?, ?) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)",
            'ss',
            [$k, $v]
        );
    }

    setFlash('success', 'Pengaturan sistem berhasil diperbarui.');
    redirect('pengaturan.php');
}

$flash = getFlash();
$dendaPerHari = getPengaturan($conn, 'denda_per_hari', '1000');
$lamaPinjam = getPengaturan($conn, 'lama_pinjam', '7');
$batasBooking = getPengaturan($conn, 'batas_booking_jam', '24');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Sistem - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold mb-0">Pengaturan Sistem</h1>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> rounded-4 small mb-4"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="admin-card" style="max-width: 620px;">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-medium">Tarif Denda per Hari (Rp)</label>
                <input type="number" name="denda_per_hari" class="form-control" min="0" value="<?= e($dendaPerHari) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-medium">Lama Peminjaman Default (Hari)</label>
                <input type="number" name="lama_pinjam" class="form-control" min="1" value="<?= e($lamaPinjam) ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-medium">Batas Pengambilan Booking (Jam)</label>
                <input type="number" name="batas_booking_jam" class="form-control" min="1" value="<?= e($batasBooking) ?>" required>
            </div>
            <button type="submit" name="simpan" class="btn btn-primary px-4" style="border-radius: 10px;">Simpan Pengaturan</button>
        </form>
    </div>
</main>
</body>
</html>
