<?php
include '../config/koneksi.php';
include '../config/functions.php';

$keyword = trim($_GET['keyword'] ?? '');
if ($keyword === '') {
    exit;
}

$like = '%' . $keyword . '%';
$books = dbFetchAll(
    $conn,
    "SELECT b.id_buku, b.judul, b.tahun_terbit, b.cover, ROUND(AVG(u.rating), 1) AS rata_rating
     FROM buku b
     LEFT JOIN ulasan u ON b.id_buku = u.id_buku
     WHERE b.judul LIKE ?
     GROUP BY b.id_buku
     ORDER BY b.id_buku DESC",
    's',
    [$like]
);

if (empty($books)) {
    echo '<div class="bg-white rounded-4 p-4 text-center text-muted small">Buku tidak ditemukan.</div>';
    exit;
}
?>
<h3 class="h5 fw-bold mb-3">Hasil Pencarian</h3>
<div class="row g-3">
    <?php foreach ($books as $data): ?>
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card card-book">
                <img
                    src="../assets/img/<?= e(trim((string) $data['cover'])) ?>"
                    alt="<?= e($data['judul']) ?>"
                    onerror="this.src='../assets/img/default.png'"
                >
                <div class="card-body d-flex flex-column p-3">
                    <div class="book-title mb-1"><?= e($data['judul']) ?></div>
                    <small class="text-muted mb-3">
                        Tahun <?= e($data['tahun_terbit']) ?> &bull; Rating <?= $data['rata_rating'] !== null ? e($data['rata_rating']) : '0.0' ?>
                    </small>
                    <div class="mt-auto d-flex gap-2">
                        <a href="baca.php?id=<?= (int) $data['id_buku'] ?>" class="btn btn-primary btn-sm flex-fill" style="border-radius: 10px;">Baca</a>
                        <button type="button" onclick="favorit(<?= (int) $data['id_buku'] ?>)" class="btn btn-outline-secondary btn-sm" style="border-radius: 10px;">Favorit</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
