<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekMember('../login.php');

$idUser = (int) $_SESSION['id_user'];
$idBuku = (int) ($_POST['id_buku'] ?? 0);
$rating = max(1, min(5, (int) ($_POST['rating'] ?? 5)));
$komentar = trim($_POST['komentar'] ?? '');

if ($idBuku <= 0 || $komentar === '') {
    redirect('../member/dashboard.php');
}

dbInsert(
    $conn,
    "INSERT INTO ulasan (id_user, id_buku, rating, komentar) VALUES (?, ?, ?, ?)",
    'iiis',
    [$idUser, $idBuku, $rating, $komentar]
);

redirect('../member/baca.php?id=' . $idBuku);
