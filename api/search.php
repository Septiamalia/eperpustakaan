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
    echo '<div class="card text-muted text-small" style="text-align:center; padding:32px;">Buku tidak ditemukan.</div>';
    exit;
}
?>
<h3 class="mb-3" style="font-size: 1.05rem;">Hasil Pencarian</h3>
<div class="book-grid">
    <?php foreach ($books as $data): ?>
        <?php $isEbook = $data['tipe'] === 'ebook'; ?>
        <article class="book-card">
            <img
                class="book-card-img"
                src="../assets/img/<?= e(trim((string) $data['cover'])) ?>"
                alt="<?= e($data['judul']) ?>"
                onerror="this.src='../assets/img/default.png'"
            >
            <div class="book-card-body">
                <div class="flex-between mb-2">
                    <span class="badge <?= $isEbook ? 'badge-info' : 'badge-success' ?>">
                        <?= $isEbook ? 'E-Book' : 'Fisik' ?>
                    </span>
                    <span class="text-xs text-muted">Rating <?= $data['rata_rating'] !== null ? e($data['rata_rating']) : '0.0' ?></span>
                </div>
                <div class="book-card-title"><?= e($data['judul']) ?></div>
                <div class="text-xs text-muted mb-3">
                    <?= e($data['penulis'] ?: 'Anonim') ?> &bull;
                    <?= $isEbook ? 'Unlimited' : ((int) $data['stok'] > 0 ? 'Stok ' . (int) $data['stok'] : 'Stok Habis') ?>
                </div>
                <div class="book-card-actions">
                    <a href="../detail.php?id=<?= (int) $data['id_buku'] ?>" class="btn btn-outline btn-sm">Detail</a>
                    <?php if ($isEbook): ?>
                        <a href="baca.php?id=<?= (int) $data['id_buku'] ?>" class="btn btn-primary btn-sm">Baca</a>
                    <?php elseif ((int) $data['stok'] > 0): ?>
                        <a href="../api/pinjam.php?id=<?= (int) $data['id_buku'] ?>" class="btn btn-success btn-sm">Pinjam</a>
                    <?php else: ?>
                        <a href="../api/booking.php?aksi=buat&id=<?= (int) $data['id_buku'] ?>" class="btn btn-warning btn-sm">Booking</a>
                    <?php endif; ?>
                    <button type="button" onclick="favorit(<?= (int) $data['id_buku'] ?>)" class="btn btn-outline btn-sm">Favorit</button>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
