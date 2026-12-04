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
        <h1 style="font-size: 1.4rem;">Manajemen Peminjaman</h1>
        <div class="filter-bar" style="margin-bottom:0;">
            <a href="peminjaman.php?filter=all" class="filter-pill <?= $filter === 'all' ? 'active' : '' ?>">Semua</a>
            <a href="peminjaman.php?filter=dipinjam" class="filter-pill <?= $filter === 'dipinjam' ? 'active' : '' ?>">Dipinjam</a>
            <a href="peminjaman.php?filter=telat" class="filter-pill <?= $filter === 'telat' ? 'active' : '' ?>">Telat</a>
            <a href="peminjaman.php?filter=dikembalikan" class="filter-pill <?= $filter === 'dikembalikan' ? 'active' : '' ?>">Dikembalikan</a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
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
                                <td><?= $idx + 1 ?></td>
                                <td>
                                    <div class="fw-medium"><?= e($row['nama_member']) ?></div>
                                    <div class="text-xs text-muted"><?= e($row['email']) ?></div>
                                </td>
                                <td><?= e($row['judul']) ?></td>
                                <td><?= e($row['tanggal_pinjam']) ?></td>
                                <td><?= e($row['tanggal_kembali']) ?></td>
                                <td>
                                    <?php if ($row['status'] === 'dikembalikan'): ?>
                                        <span class="badge badge-success">Dikembalikan</span>
                                    <?php elseif ($row['is_telat']): ?>
                                        <span class="badge badge-danger">Telat <?= (int) $row['hari_telat'] ?> hari</span>
                                    <?php else: ?>
                                        <span class="badge badge-navy">Dipinjam</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= (int) $row['denda'] > 0 ? 'Rp ' . number_format((int) $row['denda'], 0, ',', '.') : '-' ?></td>
                                <td>
                                    <?php if ($row['status'] === 'dipinjam'): ?>
                                        <form method="POST" onsubmit="return confirm('Konfirmasi buku telah dikembalikan?')">
                                            <input type="hidden" name="id_peminjaman" value="<?= (int) $row['id_peminjaman'] ?>">
                                            <button type="submit" name="kembalikan" class="btn btn-success btn-sm">Konfirmasi Dikembalikan</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted text-small">Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-muted text-small" style="text-align:center; padding: 28px;">Belum ada data peminjaman.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
