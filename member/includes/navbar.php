<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$navIdUser = (int) ($_SESSION['id_user'] ?? 0);
$navNamaUser = $_SESSION['nama'] ?? 'Member';
$navTelat = (int) (dbFetchOne($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE id_user = ? AND status = 'dipinjam' AND tanggal_kembali < CURDATE()", 'i', [$navIdUser])['total'] ?? 0);
$navDenda = (int) (dbFetchOne($conn, "SELECT COALESCE(SUM(denda), 0) AS total FROM peminjaman WHERE id_user = ? AND status_denda = 'belum' AND denda > 0", 'i', [$navIdUser])['total'] ?? 0);
$navNotif = hitungNotifikasiBelumDibaca($conn, $navIdUser);
?>
<nav class="navbar">
    <a href="../index.php" class="navbar-brand"><i class="fa-solid fa-book-open"></i> ePerpustakaan</a>
    <button type="button" class="nav-toggle" data-target="memberNav"><i class="fa-solid fa-bars"></i> Menu</button>

    <div class="nav-collapse" id="memberNav">
        <ul class="nav-links">
            <li><a class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">Beranda</a></li>
            <li>
                <a class="nav-link <?= $currentPage === 'peminjaman_saya.php' ? 'active' : '' ?>" href="peminjaman_saya.php">
                    Peminjaman
                    <?php if ($navTelat > 0): ?>
                        <span class="badge badge-danger"><?= $navTelat ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li><a class="nav-link <?= $currentPage === 'booking_saya.php' ? 'active' : '' ?>" href="booking_saya.php">Booking</a></li>
            <li>
                <a class="nav-link <?= $currentPage === 'denda_saya.php' ? 'active' : '' ?>" href="denda_saya.php">
                    Denda
                    <?php if ($navDenda > 0): ?>
                        <span class="badge badge-danger">!</span>
                    <?php endif; ?>
                </a>
            </li>
            <li><a class="nav-link <?= $currentPage === 'favorit.php' ? 'active' : '' ?>" href="favorit.php">Favorit</a></li>
            <li><a class="nav-link <?= $currentPage === 'ulasan_saya.php' ? 'active' : '' ?>" href="ulasan_saya.php">Ulasan</a></li>
        </ul>

        <div class="nav-actions">
            <a href="notifikasi.php" class="btn btn-outline btn-sm">
                <i class="fa-solid fa-bell"></i> Notifikasi
                <?php if ($navNotif > 0): ?>
                    <span class="badge badge-navy"><?= $navNotif ?></span>
                <?php endif; ?>
            </a>

            <div class="dropdown">
                <button type="button" class="btn btn-outline btn-sm" data-dropdown-toggle>
                    <i class="fa-solid fa-user"></i> <?= e($navNamaUser) ?>
                </button>
                <ul class="dropdown-menu">
                    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                        <li><a class="dropdown-item" href="../admin/dashboard.php"><i class="fa-solid fa-shield-halved"></i> Dashboard Admin</a></li>
                    <?php endif; ?>
                    <li><a class="dropdown-item" href="profil.php"><i class="fa-solid fa-id-card"></i> Profil Saya</a></li>
                    <li><a class="dropdown-item" href="../index.php"><i class="fa-solid fa-globe"></i> Katalog Publik</a></li>
                    <li><div class="dropdown-divider"></div></li>
                    <li><a class="dropdown-item danger" href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>
