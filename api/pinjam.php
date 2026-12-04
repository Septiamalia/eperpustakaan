<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekMember('../login.php');

$idUser = (int) $_SESSION['id_user'];
$idBuku = (int) ($_GET['id'] ?? $_POST['id_buku'] ?? 0);

if ($idBuku <= 0) {
    redirect('../member/dashboard.php');
}

$tanggalPinjam = date('Y-m-d');
$lamaPinjam = (int) getPengaturan($conn, 'lama_pinjam', '7');
$tanggalKembali = date('Y-m-d', strtotime("+{$lamaPinjam} days"));

$cek = dbFetchOne(
    $conn,
    "SELECT id_peminjaman FROM peminjaman WHERE id_user = ? AND id_buku = ? AND status = 'dipinjam'",
    'ii',
    [$idUser, $idBuku]
);

if ($cek) {
    echo "<script>alert('Buku sedang Anda pinjam.'); window.location='../member/dashboard.php';</script>";
    exit;
}

dbInsert(
    $conn,
    "INSERT INTO peminjaman (id_user, id_buku, tanggal_pinjam, tanggal_kembali, status) VALUES (?, ?, ?, ?, 'dipinjam')",
    'iiss',
    [$idUser, $idBuku, $tanggalPinjam, $tanggalKembali]
);

echo "<script>alert('Berhasil meminjam buku.'); window.location='../member/dashboard.php';</script>";
