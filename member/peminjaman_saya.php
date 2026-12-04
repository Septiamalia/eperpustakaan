<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekMember('../login.php');

$idUser = (int) $_SESSION['id_user'];
$flash = getFlash();

$pinjamanList = dbFetchAll(
    $conn,
    "SELECT p.*, b.judul, b.penulis, b.cover
     FROM peminjaman p
     JOIN buku b ON p.id_buku = b.id_buku
     WHERE p.id_user = ?
     ORDER BY p.id_peminjaman DESC",
    'i',
    [$idUser]
);

$hariIni = date('Y-m-d');
$aktifList = [];
$riwayatList = [];

foreach ($pinjamanList as $row) {
    if ($row['status'] === 'dipinjam') {
        $isTelat = $hariIni > $row['tanggal_kembali'];
        $hariTelat = $isTelat ? (int) ((strtotime($hariIni) - strtotime($row['tanggal_kembali'])) / 86400) : 0;
        $row['is_telat'] = $isTelat;
        $row['hari_telat'] = $hariTelat;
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
    <title>Peminjaman Saya - ePerpustakaan</title>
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
            <h1 class="h4 fw-bold mb-1">Peminjaman Saya</h1>
            <p class="text-muted small mb-0">Daftar buku fisik yang sedang dipinjam dan riwayat pengembalian.</p>
        </div>
        <a href="dashboard.php" class="btn btn-dark btn-sm" style="border-radius: 10px;">Kembali ke Dashboard</a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> rounded-4 small mb-4"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="card-panel mb-4">
        <h2 class="h6 fw-bold mb-3">Pinjaman Aktif (<?= count($aktifList) ?>)</h2>
        <?php if (!empty($aktifList)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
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
                                <td class="small"><?= e($item['tanggal_pinjam']) ?></td>
                                <td class="small"><?= e($item['tanggal_kembali']) ?></td>
                                <td>
                                    <?php if ($item['is_telat']): ?>
                                        <span class="badge bg-danger">Telat <?= (int) $item['hari_telat'] ?> hari</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary-subtle text-primary">Dipinjam</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="../detail.php?id=<?= (int) $item['id_buku'] ?>" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">Detail</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted small mb-0">Tidak ada peminjaman aktif saat ini.</p>
        <?php endif; ?>
    </div>

    <div class="card-panel">
        <h2 class="h6 fw-bold mb-3">Riwayat Pengembalian (<?= count($riwayatList) ?>)</h2>
        <?php if (!empty($riwayatList)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Dikembalikan</th>
                            <th>Denda</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayatList as $item): ?>
                            <tr>
                                <td class="small fw-medium"><?= e($item['judul']) ?></td>
                                <td class="small"><?= e($item['tanggal_pinjam']) ?></td>
                                <td class="small"><?= e($item['tanggal_dikembalikan_real'] ?: '-') ?></td>
                                <td class="small">Rp <?= number_format((int) $item['denda'], 0, ',', '.') ?></td>
                                <td>
                                    <span class="badge bg-success-subtle text-success">Dikembalikan</span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted small mb-0">Belum ada riwayat pengembalian.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
