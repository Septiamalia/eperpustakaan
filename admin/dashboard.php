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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Dashboard Admin</h1>
            <p class="text-muted small mb-0">Selamat datang, <?= e($_SESSION['nama'] ?? 'Admin') ?></p>
        </div>
        <div class="d-flex gap-2">
            <a href="laporan.php" class="btn btn-outline-primary btn-sm px-3" style="border-radius: 10px;">Laporan</a>
            <a href="tambah_buku.php" class="btn btn-primary btn-sm px-3" style="border-radius: 10px;">Tambah Buku</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg col-md-4 col-6">
            <div class="admin-card text-center">
                <div class="h3 fw-bold text-primary mb-1"><?= $totalBuku ?></div>
                <div class="small text-muted">Total Buku</div>
            </div>
        </div>
        <div class="col-lg col-md-4 col-6">
            <div class="admin-card text-center">
                <div class="h3 fw-bold text-primary mb-1"><?= $totalMember ?></div>
                <div class="small text-muted">Total Member</div>
            </div>
        </div>
        <div class="col-lg col-md-4 col-6">
            <div class="admin-card text-center">
                <div class="h3 fw-bold text-success mb-1"><?= $pinjamanAktif ?></div>
                <div class="small text-muted">Pinjaman Aktif</div>
            </div>
        </div>
        <div class="col-lg col-md-6 col-6">
            <div class="admin-card text-center">
                <div class="h3 fw-bold text-warning mb-1"><?= $bookingAktifCount ?></div>
                <div class="small text-muted">Booking Aktif</div>
            </div>
        </div>
        <div class="col-lg col-md-6 col-12">
            <div class="admin-card text-center">
                <div class="h5 fw-bold text-danger mb-1">Rp <?= number_format($dendaBelum, 0, ',', '.') ?></div>
                <div class="small text-muted">Denda Belum Lunas</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="admin-card h-100">
                <h2 class="h6 fw-bold mb-3">Grafik Peminjaman per Bulan</h2>
                <canvas id="loanChart" height="140"></canvas>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="admin-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Booking Aktif</h2>
                    <a href="booking.php" class="small text-decoration-none">Lihat Semua</a>
                </div>
                <?php if (!empty($bookingAktifList)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Member</th>
                                    <th>Buku</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookingAktifList as $ba): ?>
                                    <tr>
                                        <td class="small"><?= e($ba['nama_member']) ?></td>
                                        <td class="small"><?= e($ba['judul']) ?></td>
                                        <td>
                                            <?php if ($ba['status'] === 'siap'): ?>
                                                <span class="badge bg-success">Siap</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Antrian</span>
                                            <?php endif; ?>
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
        </div>
    </div>

    <div class="admin-card">
        <h2 class="h6 fw-bold mb-3">Buku Terbaru</h2>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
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
                            <td class="small fw-medium"><?= e($b['judul']) ?></td>
                            <td>
                                <span class="badge <?= $b['tipe'] === 'ebook' ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success' ?>">
                                    <?= $b['tipe'] === 'ebook' ? 'E-Book' : 'Fisik' ?>
                                </span>
                            </td>
                            <td class="small"><?= e($b['nama_kategori']) ?></td>
                            <td class="small"><?= e($b['tahun_terbit']) ?></td>
                            <td class="small"><?= $b['tipe'] === 'ebook' ? 'Unlimited' : (int) $b['stok'] ?></td>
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
                backgroundColor: '#4e73df',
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
