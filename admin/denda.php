<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekAdmin('../login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lunas'])) {
    $idPeminjaman = (int) ($_POST['id_peminjaman'] ?? 0);
    if ($idPeminjaman > 0) {
        $dendaRow = dbFetchOne(
            $conn,
            "SELECT p.id_user, p.denda, b.judul
             FROM peminjaman p
             JOIN buku b ON p.id_buku = b.id_buku
             WHERE p.id_peminjaman = ? AND p.denda > 0",
            'i',
            [$idPeminjaman]
        );
        if ($dendaRow) {
            dbExecute(
                $conn,
                "UPDATE peminjaman SET status_denda = 'lunas' WHERE id_peminjaman = ? AND denda > 0",
                'i',
                [$idPeminjaman]
            );
            kirimNotifikasi(
                $conn,
                (int) $dendaRow['id_user'],
                'Denda Lunas',
                'Pembayaran denda buku "' . $dendaRow['judul'] . '" sebesar Rp ' . number_format((int) $dendaRow['denda'], 0, ',', '.') . ' telah ditandai lunas.'
            );
            setFlash('success', 'Pembayaran denda berhasil ditandai lunas.');
        }
    }
    redirect('denda.php');
}

$filter = $_GET['filter'] ?? 'all';
$flash = getFlash();

$rows = dbFetchAll(
    $conn,
    "SELECT p.*, u.nama AS nama_member, u.email, b.judul
     FROM peminjaman p
     JOIN users u ON p.id_user = u.id_user
     JOIN buku b ON p.id_buku = b.id_buku
     WHERE p.denda > 0
     ORDER BY p.status_denda ASC, p.id_peminjaman DESC"
);

$totalBelum = 0;
$totalLunas = 0;
$filteredRows = [];

foreach ($rows as $r) {
    if ($r['status_denda'] === 'belum') {
        $totalBelum += (int) $r['denda'];
    } else {
        $totalLunas += (int) $r['denda'];
    }
    if ($filter === 'belum' && $r['status_denda'] !== 'belum') {
        continue;
    }
    if ($filter === 'lunas' && $r['status_denda'] !== 'lunas') {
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
    <title>Manajemen Denda - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h1 class="h4 fw-bold mb-0">Manajemen Denda</h1>
        <div class="d-flex gap-2">
            <a href="denda.php?filter=all" class="btn btn-sm <?= $filter === 'all' ? 'btn-primary' : 'btn-outline-secondary' ?>" style="border-radius: 10px;">Semua</a>
            <a href="denda.php?filter=belum" class="btn btn-sm <?= $filter === 'belum' ? 'btn-danger' : 'btn-outline-danger' ?>" style="border-radius: 10px;">Belum Lunas</a>
            <a href="denda.php?filter=lunas" class="btn btn-sm <?= $filter === 'lunas' ? 'btn-success' : 'btn-outline-success' ?>" style="border-radius: 10px;">Lunas</a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> rounded-4 small mb-4"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="admin-card text-center">
                <div class="h4 fw-bold text-danger mb-1">Rp <?= number_format($totalBelum, 0, ',', '.') ?></div>
                <div class="small text-muted">Denda Belum Lunas</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="admin-card text-center">
                <div class="h4 fw-bold text-success mb-1">Rp <?= number_format($totalLunas, 0, ',', '.') ?></div>
                <div class="small text-muted">Denda Terkumpul (Lunas)</div>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Member</th>
                        <th>Buku</th>
                        <th>Jatuh Tempo</th>
                        <th>Dikembalikan</th>
                        <th>Nominal</th>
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
                                <td class="small"><?= e($row['tanggal_kembali']) ?></td>
                                <td class="small"><?= e($row['tanggal_dikembalikan_real'] ?: '-') ?></td>
                                <td class="small fw-semibold">Rp <?= number_format((int) $row['denda'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($row['status_denda'] === 'belum'): ?>
                                        <span class="badge bg-danger">Belum Lunas</span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success">Lunas</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['status_denda'] === 'belum'): ?>
                                        <form method="POST" onsubmit="return confirm('Tandai denda ini sudah dibayar lunas?')">
                                            <input type="hidden" name="id_peminjaman" value="<?= (int) $row['id_peminjaman'] ?>">
                                            <button type="submit" name="lunas" class="btn btn-success btn-sm" style="border-radius: 8px;">Tandai Lunas</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted small">Terbayar</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted small py-4">Tidak ada data denda.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
