<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

$keyword = trim($_GET['keyword'] ?? '');
if ($keyword === '') {
    exit;
}

$like = '%' . $keyword . '%';
$books = dbFetchAll(
    $conn,
    "SELECT b.id_buku, b.judul, b.tipe, b.penulis, b.tahun_terbit, b.stok, b.cover, ROUND(AVG(u.rating), 1) AS rata_rating
     FROM buku b
     LEFT JOIN ulasan u ON b.id_buku = u.id_buku
     WHERE b.judul LIKE ? OR b.penulis LIKE ?
     GROUP BY b.id_buku
     ORDER BY b.id_buku DESC",
    'ss',
    [$like, $like]
);

if (empty($books)) {
    echo '<div class="bg-white rounded-4 p-4 text-center text-muted small">Buku tidak ditemukan.</div>';
    exit;
}
?>
<h3 class="h5 fw-bold mb-3">Hasil Pencarian</h3>
<div class="row g-3">
    <?php foreach ($books as $data): ?>
        <?php $isEbook = $data['tipe'] === 'ebook'; ?>
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card card-book">
                <img
                    src="../assets/img/<?= e(trim((string) $data['cover'])) ?>"
                    alt="<?= e($data['judul']) ?>"
                    onerror="this.src='../assets/img/default.png'"
                >
                <div class="card-body d-flex flex-column p-3">
                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span class="badge <?= $isEbook ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success' ?>">
                            <?= $isEbook ? 'E-Book' : 'Fisik' ?>
                        </span>
                        <small class="text-muted">Rating <?= $data['rata_rating'] !== null ? e($data['rata_rating']) : '0.0' ?></small>
                    </div>
                    <div class="book-title mb-1"><?= e($data['judul']) ?></div>
                    <small class="text-muted mb-3">
                        <?= e($data['penulis'] ?: 'Anonim') ?> &bull;
                        <?= $isEbook ? 'Unlimited' : ((int) $data['stok'] > 0 ? 'Stok ' . (int) $data['stok'] : 'Stok Habis') ?>
                    </small>
                    <div class="mt-auto d-flex gap-2">
                        <a href="../detail.php?id=<?= (int) $data['id_buku'] ?>" class="btn btn-outline-secondary btn-sm" style="border-radius: 10px;">Detail</a>
                        <?php if ($isEbook): ?>
                            <a href="baca.php?id=<?= (int) $data['id_buku'] ?>" class="btn btn-primary btn-sm flex-fill" style="border-radius: 10px;">Baca</a>
                        <?php elseif ((int) $data['stok'] > 0): ?>
                            <a href="../api/pinjam.php?id=<?= (int) $data['id_buku'] ?>" class="btn btn-success btn-sm flex-fill" style="border-radius: 10px;">Pinjam</a>
                        <?php else: ?>
                            <a href="../api/booking.php?aksi=buat&id=<?= (int) $data['id_buku'] ?>" class="btn btn-warning btn-sm flex-fill text-dark" style="border-radius: 10px;">Booking</a>
                        <?php endif; ?>
                        <button type="button" onclick="favorit(<?= (int) $data['id_buku'] ?>)" class="btn btn-outline-secondary btn-sm" style="border-radius: 10px;">Favorit</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
