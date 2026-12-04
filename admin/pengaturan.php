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
        <h1 style="font-size: 1.4rem;">Pengaturan Sistem</h1>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="card" style="max-width: 580px;">
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Tarif Denda per Hari (Rp)</label>
                <input type="number" name="denda_per_hari" class="form-control" min="0" value="<?= e($dendaPerHari) ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Lama Peminjaman Default (Hari)</label>
                <input type="number" name="lama_pinjam" class="form-control" min="1" value="<?= e($lamaPinjam) ?>" required>
            </div>
            <div class="form-group mb-4">
                <label class="form-label">Batas Pengambilan Booking (Jam)</label>
                <input type="number" name="batas_booking_jam" class="form-control" min="1" value="<?= e($batasBooking) ?>" required>
            </div>
            <button type="submit" name="simpan" class="btn btn-primary">Simpan Pengaturan</button>
        </form>
    </div>
</main>
</body>
</html>
