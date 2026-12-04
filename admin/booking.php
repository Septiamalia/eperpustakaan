<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekAdmin('../login.php');
prosesBookingKedaluwarsa($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['diambil'])) {
    $idBooking = (int) ($_POST['id_booking'] ?? 0);
    if ($idBooking > 0) {
        $lamaPinjam = max(1, (int) getPengaturan($conn, 'lama_pinjam', '7'));
        $tanggalPinjam = date('Y-m-d');
        $tanggalKembali = date('Y-m-d', strtotime("+{$lamaPinjam} days"));

        mysqli_begin_transaction($conn);
        try {
            $booking = dbFetchOne(
                $conn,
                "SELECT b.id_booking, b.id_user, b.id_buku, b.status, bk.judul
                 FROM booking b
                 JOIN buku bk ON b.id_buku = bk.id_buku
                 WHERE b.id_booking = ? FOR UPDATE",
                'i',
                [$idBooking]
            );

            if (!$booking || $booking['status'] !== 'siap') {
                throw new RuntimeException('Booking tidak valid atau belum siap diambil.');
            }

            dbExecute($conn, "UPDATE booking SET status = 'diambil' WHERE id_booking = ?", 'i', [$idBooking]);
            dbInsert(
                $conn,
                "INSERT INTO peminjaman (id_user, id_buku, tanggal_pinjam, tanggal_kembali, status) VALUES (?, ?, ?, ?, 'dipinjam')",
                'iiss',
                [(int) $booking['id_user'], (int) $booking['id_buku'], $tanggalPinjam, $tanggalKembali]
            );

            kirimNotifikasi(
                $conn,
                (int) $booking['id_user'],
                'Booking Diambil',
                'Buku "' . $booking['judul'] . '" telah diambil dan tercatat sebagai peminjaman aktif hingga ' . $tanggalKembali . '.'
            );

            mysqli_commit($conn);
            setFlash('success', 'Booking ditandai diambil dan peminjaman aktif berhasil dibuat.');
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            setFlash('danger', $e->getMessage());
        }
    }
    redirect('booking.php');
}

$filter = $_GET['filter'] ?? 'all';
$flash = getFlash();

$rows = dbFetchAll(
    $conn,
    "SELECT b.*, u.nama AS nama_member, u.email, bk.judul
     FROM booking b
     JOIN users u ON b.id_user = u.id_user
     JOIN buku bk ON b.id_buku = bk.id_buku
     ORDER BY b.id_booking DESC"
);

$filteredRows = [];
foreach ($rows as $r) {
    if ($filter !== 'all' && $r['status'] !== $filter) {
        continue;
    }
    $filteredRows[] = $r;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Booking - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h1 class="h4 fw-bold mb-0">Manajemen Booking</h1>
        <div class="d-flex flex-wrap gap-2">
            <a href="booking.php?filter=all" class="btn btn-sm <?= $filter === 'all' ? 'btn-primary' : 'btn-outline-secondary' ?>" style="border-radius: 10px;">Semua</a>
            <a href="booking.php?filter=siap" class="btn btn-sm <?= $filter === 'siap' ? 'btn-success' : 'btn-outline-success' ?>" style="border-radius: 10px;">Siap</a>
            <a href="booking.php?filter=menunggu" class="btn btn-sm <?= $filter === 'menunggu' ? 'btn-warning' : 'btn-outline-warning' ?>" style="border-radius: 10px;">Menunggu</a>
            <a href="booking.php?filter=diambil" class="btn btn-sm <?= $filter === 'diambil' ? 'btn-primary' : 'btn-outline-primary' ?>" style="border-radius: 10px;">Diambil</a>
            <a href="booking.php?filter=hangus" class="btn btn-sm <?= $filter === 'hangus' ? 'btn-danger' : 'btn-outline-danger' ?>" style="border-radius: 10px;">Hangus</a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> rounded-4 small mb-4"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Member</th>
                        <th>Buku</th>
                        <th>Tanggal Booking</th>
                        <th>Batas Ambil</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($filteredRows)): ?>
                        <?php foreach ($filteredRows as $idx => $row): ?>
                            <tr>
                                <td class="small"><?= $idx + 1 ?></td>
                                <td>
                                    <div class="small fw-medium"><?= e($row['nama_member']) ?></div>
                                    <div class="text-muted" style="font-size: 12px;"><?= e($row['email']) ?></div>
                                </td>
                                <td class="small"><?= e($row['judul']) ?></td>
                                <td class="small"><?= e($row['tanggal_booking']) ?></td>
                                <td class="small"><?= $row['status'] === 'siap' ? e($row['batas_ambil']) : '-' ?></td>
                                <td>
                                    <?php if ($row['status'] === 'siap'): ?>
                                        <span class="badge bg-success">Siap</span>
                                    <?php elseif ($row['status'] === 'menunggu'): ?>
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    <?php elseif ($row['status'] === 'diambil'): ?>
                                        <span class="badge bg-primary-subtle text-primary">Diambil</span>
                                    <?php elseif ($row['status'] === 'hangus'): ?>
                                        <span class="badge bg-danger-subtle text-danger">Hangus</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary">Dibatalkan</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'siap'): ?>
                                        <form method="POST" onsubmit="return confirm('Tandai booking ini sudah diambil member?')">
                                            <input type="hidden" name="id_booking" value="<?= (int) $row['id_booking'] ?>">
                                            <button type="submit" name="diambil" class="btn btn-primary btn-sm" style="border-radius: 8px;">Tandai Diambil</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted small py-4">Belum ada data booking.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
