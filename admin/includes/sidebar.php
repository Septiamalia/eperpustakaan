<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$menuItems = [
    ['file' => 'dashboard.php', 'label' => 'Dashboard', 'icon' => 'fa-gauge'],
    ['file' => 'data_buku.php', 'label' => 'Data Buku', 'icon' => 'fa-book'],
    ['file' => 'kategori.php', 'label' => 'Kategori', 'icon' => 'fa-tags'],
    ['file' => 'peminjaman.php', 'label' => 'Peminjaman', 'icon' => 'fa-arrow-right-arrow-left'],
    ['file' => 'booking.php', 'label' => 'Booking', 'icon' => 'fa-clock'],
    ['file' => 'denda.php', 'label' => 'Denda', 'icon' => 'fa-receipt'],
    ['file' => 'data_member.php', 'label' => 'Data Member', 'icon' => 'fa-users'],
    ['file' => 'data_ulasan.php', 'label' => 'Data Ulasan', 'icon' => 'fa-star'],
    ['file' => 'data_favorit.php', 'label' => 'Data Favorit', 'icon' => 'fa-heart'],
    ['file' => 'laporan.php', 'label' => 'Laporan', 'icon' => 'fa-file-pdf'],
    ['file' => 'pengaturan.php', 'label' => 'Pengaturan', 'icon' => 'fa-gear'],
];
?>
<aside class="admin-sidebar">
    <a href="dashboard.php" class="admin-brand"><i class="fa-solid fa-book-open"></i> ePerpustakaan</a>
    <nav class="admin-nav">
        <?php foreach ($menuItems as $item): ?>
            <a href="<?= e($item['file']) ?>" class="<?= $currentPage === $item['file'] ? 'active' : '' ?>">
                <i class="fa-solid <?= e($item['icon']) ?>"></i>
                <span><?= e($item['label']) ?></span>
            </a>
        <?php endforeach; ?>
        <a href="../index.php"><i class="fa-solid fa-house"></i> <span>Keluar ke Beranda</span></a>
        <a href="../member/dashboard.php"><i class="fa-solid fa-user"></i> <span>Mode Member</span></a>
        <a href="../logout.php" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span></a>
    </nav>
</aside>
<script>
window.addEventListener('pageshow', function (event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>
