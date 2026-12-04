<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$menuItems = [
    ['file' => 'dashboard.php', 'label' => 'Dashboard'],
    ['file' => 'data_buku.php', 'label' => 'Data Buku'],
    ['file' => 'kategori.php', 'label' => 'Kategori'],
    ['file' => 'peminjaman.php', 'label' => 'Peminjaman'],
    ['file' => 'booking.php', 'label' => 'Booking'],
    ['file' => 'denda.php', 'label' => 'Denda'],
    ['file' => 'data_member.php', 'label' => 'Data Member'],
    ['file' => 'data_ulasan.php', 'label' => 'Data Ulasan'],
    ['file' => 'data_favorit.php', 'label' => 'Data Favorit'],
    ['file' => 'laporan.php', 'label' => 'Laporan'],
    ['file' => 'pengaturan.php', 'label' => 'Pengaturan'],
];
?>
<aside class="admin-sidebar">
    <a href="dashboard.php" class="admin-brand">ePerpustakaan</a>
    <nav class="admin-nav">
        <?php foreach ($menuItems as $item): ?>
            <a href="<?= e($item['file']) ?>" class="<?= $currentPage === $item['file'] ? 'active' : '' ?>">
                <?= e($item['label']) ?>
            </a>
        <?php endforeach; ?>
        <a href="../index.php">Lihat Katalog</a>
        <a href="../logout.php" class="logout-link">Logout</a>
    </nav>
</aside>
