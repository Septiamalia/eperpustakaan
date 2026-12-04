<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekAdmin('../login.php');
prosesBookingKedaluwarsa($conn);

$totalBuku = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM buku")['total'] ?? 0);
$totalMember = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'member'")['total'] ?? 0);
$pinjamanAktif = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE status = 'dipinjam'")['total'] ?? 0);
$bookingAktifCount = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM booking WHERE status IN ('siap', 'menunggu')")['total'] ?? 0);
$dendaBelum = (int) (dbFetchOne($conn, "SELECT COALESCE(SUM(denda), 0) AS total FROM peminjaman WHERE status_denda = 'belum' AND denda > 0")['total'] ?? 0);

$chartRows = dbFetchAll(
    $conn,
    "SELECT DATE_FORMAT(tanggal_pinjam, '%Y-%m') AS bulan, COUNT(*) AS total
     FROM peminjaman
     GROUP BY bulan
     ORDER BY bulan ASC
     LIMIT 12"
);

$chartLabels = [];
$chartValues = [];
foreach ($chartRows as $cr) {
    $chartLabels[] = $cr['bulan'];
    $chartValues[] = (int) $cr['total'];
}
if (empty($chartLabels)) {
    $chartLabels = [date('Y-m')];
    $chartValues = [0];
}

$bookingAktifList = dbFetchAll(
    $conn,
    "SELECT b.id_booking, b.status, b.batas_ambil, u.nama AS nama_member, bk.judul
     FROM booking b
     JOIN users u ON b.id_user = u.id_user
     JOIN buku bk ON b.id_buku = bk.id_buku
     WHERE b.status IN ('siap', 'menunggu')
     ORDER BY b.id_booking DESC
     LIMIT 6"
);

$bukuTerbaru = dbFetchAll(
    $conn,
    "SELECT b.id_buku, b.judul, b.tipe, b.tahun_terbit, b.stok, COALESCE(k.nama_kategori, 'Umum') AS nama_kategori
     FROM buku b
     LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
     ORDER BY b.id_buku DESC
     LIMIT 6"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - ePerpustakaan</title>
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
        <div>
            <h1 style="font-size: 1.4rem;">Dashboard Admin</h1>
            <p class="text-muted text-small">Selamat datang, <?= e($_SESSION['nama'] ?? 'Admin') ?></p>
        </div>
        <div class="flex-row">
            <a href="../index.php" class="btn btn-outline btn-sm"><i class="fa-solid fa-arrow-left"></i> Keluar Dashboard</a>
            <a href="laporan.php" class="btn btn-outline-navy btn-sm"><i class="fa-solid fa-file-pdf"></i> Laporan</a>
            <a href="tambah_buku.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Tambah Buku</a>
        </div>
    </div>

    <div class="stats-row-5">
        <div class="stats-card">
            <div class="stat-num"><?= $totalBuku ?></div>
            <div class="stat-label">Total Buku</div>
        </div>
        <div class="stats-card">
            <div class="stat-num"><?= $totalMember ?></div>
            <div class="stat-label">Total Member</div>
        </div>
        <div class="stats-card">
            <div class="stat-num" style="color: var(--success);"><?= $pinjamanAktif ?></div>
            <div class="stat-label">Pinjaman Aktif</div>
        </div>
        <div class="stats-card">
            <div class="stat-num" style="color: var(--warning);"><?= $bookingAktifCount ?></div>
            <div class="stat-label">Booking Aktif</div>
        </div>
        <div class="stats-card">
            <div class="stat-num" style="font-size: 1.15rem; color: var(--danger);">Rp <?= number_format($dendaBelum, 0, ',', '.') ?></div>
            <div class="stat-label">Denda Belum Lunas</div>
        </div>
    </div>

    <div class="admin-split">
        <div class="card">
            <h2 class="mb-3" style="font-size: 1.05rem;">Grafik Peminjaman per Bulan</h2>
            <canvas id="loanChart" height="140"></canvas>
        </div>

        <div class="card">
            <div class="flex-between mb-3">
                <h2 style="font-size: 1.05rem;">Booking Aktif</h2>
                <a href="booking.php" class="text-small fw-medium">Lihat Semua</a>
            </div>
            <?php if (!empty($bookingAktifList)): ?>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Buku</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookingAktifList as $ba): ?>
                                <tr>
                                    <td><?= e($ba['nama_member']) ?></td>
                                    <td><?= e($ba['judul']) ?></td>
                                    <td>
                                        <?php if ($ba['status'] === 'siap'): ?>
                                            <span class="badge badge-success">Siap</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Antrian</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted text-small">Tidak ada booking aktif saat ini.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <h2 class="mb-3" style="font-size: 1.05rem;">Buku Terbaru</h2>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Tipe</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bukuTerbaru as $b): ?>
                        <tr>
                            <td class="fw-medium"><?= e($b['judul']) ?></td>
                            <td>
                                <span class="badge <?= $b['tipe'] === 'ebook' ? 'badge-info' : 'badge-success' ?>">
                                    <?= $b['tipe'] === 'ebook' ? 'E-Book' : 'Fisik' ?>
                                </span>
                            </td>
                            <td><?= e($b['nama_kategori']) ?></td>
                            <td><?= e($b['tahun_terbit']) ?></td>
                            <td><?= $b['tipe'] === 'ebook' ? 'Unlimited' : (int) $b['stok'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('loanChart');
if (ctx) {
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: <?= json_encode($chartValues) ?>,
                backgroundColor: '#1b2a4a',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            }
        }
    });
}
</script>
</body>
</html>
