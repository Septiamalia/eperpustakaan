<?php
include_once '../config/koneksi.php';
include_once '../config/functions.php';

cekMember('../login.php');

$idUser = (int) $_SESSION['id_user'];
$idBuku = (int) ($_GET['id'] ?? $_POST['id_buku'] ?? 0);

if ($idBuku <= 0) {
    setFlash('danger', 'Buku tidak valid.');
    redirect('../member/dashboard.php');
}

$unpaidFine = dbFetchOne(
    $conn,
    "SELECT COUNT(*) AS total FROM peminjaman WHERE id_user = ? AND denda > 0 AND status_denda = 'belum'",
    'i',
    [$idUser]
);

if ((int) ($unpaidFine['total'] ?? 0) > 0) {
    setFlash('danger', 'Anda memiliki denda yang belum lunas. Lunasi denda terlebih dahulu sebelum meminjam buku.');
    redirect('../detail.php?id=' . $idBuku);
}

$alreadyBorrowed = dbFetchOne(
    $conn,
    "SELECT id_peminjaman FROM peminjaman WHERE id_user = ? AND id_buku = ? AND status = 'dipinjam'",
    'ii',
    [$idUser, $idBuku]
);

if ($alreadyBorrowed) {
    setFlash('warning', 'Anda sedang meminjam buku ini.');
    redirect('../member/peminjaman_saya.php');
}

$lamaPinjam = max(1, (int) getPengaturan($conn, 'lama_pinjam', '7'));
$tanggalPinjam = date('Y-m-d');
$tanggalKembali = date('Y-m-d', strtotime("+{$lamaPinjam} days"));

mysqli_begin_transaction($conn);

try {
    $buku = dbFetchOne($conn, "SELECT id_buku, judul, tipe, stok FROM buku WHERE id_buku = ? FOR UPDATE", 'i', [$idBuku]);
    if (!$buku) {
        throw new RuntimeException('Buku tidak ditemukan.');
    }
    if ($buku['tipe'] !== 'fisik') {
        throw new RuntimeException('Hanya buku fisik yang dapat dipinjam.');
    }
    if ((int) $buku['stok'] <= 0) {
        throw new RuntimeException('Stok buku sedang habis.');
    }

    dbExecute($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = ? AND stok > 0", 'i', [$idBuku]);
    dbInsert(
        $conn,
        "INSERT INTO peminjaman (id_user, id_buku, tanggal_pinjam, tanggal_kembali, status) VALUES (?, ?, ?, ?, 'dipinjam')",
        'iiss',
        [$idUser, $idBuku, $tanggalPinjam, $tanggalKembali]
    );

    kirimNotifikasi(
        $conn,
        $idUser,
        'Peminjaman Berhasil',
        'Anda berhasil meminjam buku "' . $buku['judul'] . '". Harap dikembalikan sebelum ' . $tanggalKembali . '.'
    );

    mysqli_commit($conn);
    setFlash('success', 'Berhasil meminjam buku "' . $buku['judul'] . '". Batas kembali: ' . $tanggalKembali . '.');
    redirect('../member/peminjaman_saya.php');
} catch (Throwable $e) {
    mysqli_rollback($conn);
    setFlash('danger', $e->getMessage());
    redirect('../detail.php?id=' . $idBuku);
}
