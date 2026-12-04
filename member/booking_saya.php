<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekMember('../login.php');
prosesBookingKedaluwarsa($conn);

$idUser = (int) $_SESSION['id_user'];
$flash = getFlash();

$bookingList = dbFetchAll(
    $conn,
    "SELECT b.*, bk.judul, bk.penulis, bk.cover
     FROM booking b
     JOIN buku bk ON b.id_buku = bk.id_buku
     WHERE b.id_user = ?
     ORDER BY b.id_booking DESC",
    'i',
    [$idUser]
);

$aktifList = [];
$riwayatList = [];

foreach ($bookingList as $row) {
    if (in_array($row['status'], ['menunggu', 'siap'], true)) {
        $aktifList[] = $row;
    } else {
        $riwayatList[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Saya - ePerpustakaan</title>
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
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Booking &amp; Antrian Saya</h1>
            <p class="text-muted small mb-0">Daftar reservasi buku fisik dan status antrian Anda.</p>
        </div>
        <a href="dashboard.php" class="btn btn-dark btn-sm" style="border-radius: 10px;">Kembali ke Dashboard</a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> rounded-4 small mb-4"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="card-panel mb-4">
        <h2 class="h6 fw-bold mb-3">Booking Aktif (<?= count($aktifList) ?>)</h2>
        <?php if (!empty($aktifList)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Buku</th>
                            <th>Tanggal Booking</th>
                            <th>Batas Ambil</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($aktifList as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img
                                            src="../assets/img/<?= e(trim((string) $item['cover'])) ?>"
                                            alt="<?= e($item['judul']) ?>"
                                            style="width: 40px; height: 54px; object-fit: cover; border-radius: 6px;"
                                            onerror="this.src='../assets/img/default.png'"
                                        >
                                        <div>
                                            <div class="small fw-semibold"><?= e($item['judul']) ?></div>
                                            <div class="text-muted" style="font-size: 12px;"><?= e($item['penulis'] ?: '-') ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="small"><?= e($item['tanggal_booking']) ?></td>
                                <td class="small"><?= $item['status'] === 'siap' ? e($item['batas_ambil']) : '-' ?></td>
                                <td>
                                    <?php if ($item['status'] === 'siap'): ?>
                                        <span class="badge bg-success">Siap Diambil</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Menunggu Antrian</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form action="../api/booking.php" method="POST" onsubmit="return confirm('Batalkan booking ini?')">
                                        <input type="hidden" name="aksi" value="batalkan">
                                        <input type="hidden" name="id_booking" value="<?= (int) $item['id_booking'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm" style="border-radius: 8px;">Batalkan</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted small mb-0">Tidak ada booking aktif saat ini.</p>
        <?php endif; ?>
    </div>

    <div class="card-panel">
        <h2 class="h6 fw-bold mb-3">Riwayat Booking (<?= count($riwayatList) ?>)</h2>
        <?php if (!empty($riwayatList)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tanggal Booking</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayatList as $item): ?>
                            <tr>
                                <td class="small fw-medium"><?= e($item['judul']) ?></td>
                                <td class="small"><?= e($item['tanggal_booking']) ?></td>
                                <td>
                                    <?php if ($item['status'] === 'diambil'): ?>
                                        <span class="badge bg-primary-subtle text-primary">Diambil</span>
                                    <?php elseif ($item['status'] === 'hangus'): ?>
                                        <span class="badge bg-danger-subtle text-danger">Hangus</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary">Dibatalkan</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted small mb-0">Belum ada riwayat booking.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
