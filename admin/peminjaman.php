<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekAdmin('../login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kembalikan'])) {
    $idPeminjaman = (int) ($_POST['id_peminjaman'] ?? 0);
    if ($idPeminjaman > 0) {
        $dendaPerHari = max(0, (int) getPengaturan($conn, 'denda_per_hari', '1000'));
        $hariIni = date('Y-m-d');

        mysqli_begin_transaction($conn);
        try {
            $pinjam = dbFetchOne(
                $conn,
                "SELECT p.id_peminjaman, p.id_user, p.id_buku, p.tanggal_kembali, p.status, b.judul
                 FROM peminjaman p
                 JOIN buku b ON p.id_buku = b.id_buku
                 WHERE p.id_peminjaman = ? FOR UPDATE",
                'i',
                [$idPeminjaman]
            );
            if (!$pinjam || $pinjam['status'] !== 'dipinjam') {
                throw new RuntimeException('Data peminjaman tidak valid atau sudah dikembalikan.');
            }

            $hariTelat = 0;
            if ($hariIni > $pinjam['tanggal_kembali']) {
                $hariTelat = (int) ((strtotime($hariIni) - strtotime($pinjam['tanggal_kembali'])) / 86400);
            }

            $denda = $hariTelat * $dendaPerHari;
            $statusDenda = $denda > 0 ? 'belum' : 'lunas';

            dbExecute(
                $conn,
                "UPDATE peminjaman SET status = 'dikembalikan', tanggal_dikembalikan_real = ?, denda = ?, status_denda = ? WHERE id_peminjaman = ?",
                'sisi',
                [$hariIni, $denda, $statusDenda, $idPeminjaman]
            );

            if (!alokasikanStokKeAntrian($conn, (int) $pinjam['id_buku'])) {
                dbExecute(
                    $conn,
                    "UPDATE buku SET stok = stok + 1 WHERE id_buku = ?",
                    'i',
                    [(int) $pinjam['id_buku']]
                );
            }

            $pesanNotif = 'Pengembalian buku "' . $pinjam['judul'] . '" telah dikonfirmasi.';
            if ($denda > 0) {
                $pesanNotif .= ' Denda keterlambatan (' . $hariTelat . ' hari): Rp ' . number_format($denda, 0, ',', '.') . ' (belum lunas).';
            }
            kirimNotifikasi($conn, (int) $pinjam['id_user'], $denda > 0 ? 'Denda Tercatat' : 'Pengembalian Dikonfirmasi', $pesanNotif);

            mysqli_commit($conn);
            $msg = 'Pengembalian buku berhasil dikonfirmasi.';
            if ($denda > 0) {
                $msg .= ' Denda keterlambatan (' . $hariTelat . ' hari): Rp ' . number_format($denda, 0, ',', '.') . '.';
            }
            setFlash('success', $msg);
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            setFlash('danger', $e->getMessage());
        }
    }
    redirect('peminjaman.php');
}

$filter = $_GET['filter'] ?? 'all';
$hariIni = date('Y-m-d');
$flash = getFlash();

$rows = dbFetchAll(
    $conn,
    "SELECT p.*, u.nama AS nama_member, u.email, b.judul
     FROM peminjaman p
     JOIN users u ON p.id_user = u.id_user
     JOIN buku b ON p.id_buku = b.id_buku
     ORDER BY p.id_peminjaman DESC"
);

$filteredRows = [];
foreach ($rows as $r) {
    $isTelat = ($r['status'] === 'dipinjam') && ($hariIni > $r['tanggal_kembali']);
    $r['is_telat'] = $isTelat;
    $r['hari_telat'] = $isTelat ? (int) ((strtotime($hariIni) - strtotime($r['tanggal_kembali'])) / 86400) : 0;

    if ($filter === 'dipinjam' && $r['status'] !== 'dipinjam') {
        continue;
    }
    if ($filter === 'telat' && !$isTelat) {
        continue;
    }
    if ($filter === 'dikembalikan' && $r['status'] !== 'dikembalikan') {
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
    <title>Data Peminjaman - ePerpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h1 class="h4 fw-bold mb-0">Manajemen Peminjaman</h1>
        <div class="d-flex gap-2">
            <a href="peminjaman.php?filter=all" class="btn btn-sm <?= $filter === 'all' ? 'btn-primary' : 'btn-outline-secondary' ?>" style="border-radius: 10px;">Semua</a>
            <a href="peminjaman.php?filter=dipinjam" class="btn btn-sm <?= $filter === 'dipinjam' ? 'btn-primary' : 'btn-outline-secondary' ?>" style="border-radius: 10px;">Dipinjam</a>
            <a href="peminjaman.php?filter=telat" class="btn btn-sm <?= $filter === 'telat' ? 'btn-danger' : 'btn-outline-danger' ?>" style="border-radius: 10px;">Telat</a>
            <a href="peminjaman.php?filter=dikembalikan" class="btn btn-sm <?= $filter === 'dikembalikan' ? 'btn-success' : 'btn-outline-success' ?>" style="border-radius: 10px;">Dikembalikan</a>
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
                        <th>Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Denda</th>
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
                                <td class="small"><?= e($row['tanggal_pinjam']) ?></td>
                                <td class="small"><?= e($row['tanggal_kembali']) ?></td>
                                <td>
                                    <?php if ($row['status'] === 'dikembalikan'): ?>
                                        <span class="badge bg-success-subtle text-success">Dikembalikan</span>
                                    <?php elseif ($row['is_telat']): ?>
                                        <span class="badge bg-danger">Telat <?= (int) $row['hari_telat'] ?> hari</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary-subtle text-primary">Dipinjam</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small">
                                    <?= (int) $row['denda'] > 0 ? 'Rp ' . number_format((int) $row['denda'], 0, ',', '.') : '-' ?>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'dipinjam'): ?>
                                        <form method="POST" onsubmit="return confirm('Konfirmasi buku telah dikembalikan?')">
                                            <input type="hidden" name="id_peminjaman" value="<?= (int) $row['id_peminjaman'] ?>">
                                            <button type="submit" name="kembalikan" class="btn btn-success btn-sm" style="border-radius: 8px;">Konfirmasi Dikembalikan</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted small">Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted small py-4">Belum ada data peminjaman.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
