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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../assets/css/base.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/public.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="flex-between mb-4">
        <h1 style="font-size: 1.4rem;">Manajemen Denda</h1>
        <div class="filter-bar" style="margin-bottom:0;">
            <a href="denda.php?filter=all" class="filter-pill <?= $filter === 'all' ? 'active' : '' ?>">Semua</a>
            <a href="denda.php?filter=belum" class="filter-pill <?= $filter === 'belum' ? 'active' : '' ?>">Belum Lunas</a>
            <a href="denda.php?filter=lunas" class="filter-pill <?= $filter === 'lunas' ? 'active' : '' ?>">Lunas</a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="grid-2 mb-4">
        <div class="stats-card">
            <div class="stat-num" style="color: var(--danger);">Rp <?= number_format($totalBelum, 0, ',', '.') ?></div>
            <div class="stat-label">Denda Belum Lunas</div>
        </div>
        <div class="stats-card">
            <div class="stat-num" style="color: var(--success);">Rp <?= number_format($totalLunas, 0, ',', '.') ?></div>
            <div class="stat-label">Denda Terkumpul (Lunas)</div>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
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
                                <td><?= $idx + 1 ?></td>
                                <td>
                                    <div class="fw-medium"><?= e($row['nama_member']) ?></div>
                                    <div class="text-xs text-muted"><?= e($row['email']) ?></div>
                                </td>
                                <td><?= e($row['judul']) ?></td>
                                <td><?= e($row['tanggal_kembali']) ?></td>
                                <td><?= e($row['tanggal_dikembalikan_real'] ?: '-') ?></td>
                                <td class="fw-semibold">Rp <?= number_format((int) $row['denda'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($row['status_denda'] === 'belum'): ?>
                                        <span class="badge badge-danger">Belum Lunas</span>
                                    <?php else: ?>
                                        <span class="badge badge-success">Lunas</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['status_denda'] === 'belum'): ?>
                                        <form method="POST" onsubmit="return confirm('Tandai denda ini sudah dibayar lunas?')">
                                            <input type="hidden" name="id_peminjaman" value="<?= (int) $row['id_peminjaman'] ?>">
                                            <button type="submit" name="lunas" class="btn btn-success btn-sm">Tandai Lunas</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted text-small">Terbayar</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-muted text-small" style="text-align:center; padding: 28px;">Tidak ada data denda.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
