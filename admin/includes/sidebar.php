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
<style>
    * { font-family: 'Poppins', sans-serif; }
    body { background: #f4f7fe; color: #1f2937; }
    .admin-sidebar {
        width: 240px;
        min-height: 100vh;
        background: #ffffff;
        position: fixed;
        top: 0;
        left: 0;
        padding: 24px 18px;
        border-right: 1px solid #e5e7eb;
        z-index: 100;
    }
    .admin-brand {
        font-size: 20px;
        font-weight: 700;
        color: #4e73df;
        text-decoration: none;
        display: block;
        margin-bottom: 28px;
        padding: 0 10px;
    }
    .admin-nav a {
        display: block;
        text-decoration: none;
        color: #4b5563;
        padding: 10px 14px;
        border-radius: 10px;
        margin-bottom: 6px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .admin-nav a:hover,
    .admin-nav a.active {
        background: #4e73df;
        color: #ffffff;
    }
    .admin-nav a.logout-link {
        color: #dc2626;
        margin-top: 20px;
    }
    .admin-nav a.logout-link:hover {
        background: #fee2e2;
        color: #b91c1c;
    }
    .admin-main {
        margin-left: 240px;
        padding: 28px;
    }
    .admin-card {
        background: #ffffff;
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        padding: 22px;
    }
    @media (max-width: 768px) {
        .admin-sidebar {
            position: static;
            width: 100%;
            min-height: auto;
            border-right: none;
            border-bottom: 1px solid #e5e7eb;
        }
        .admin-main {
            margin-left: 0;
            padding: 18px;
        }
    }
</style>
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
