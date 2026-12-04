<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekMember('../login.php');

$idUser = (int) $_SESSION['id_user'];
$idBuku = (int) ($_POST['id_buku'] ?? 0);
$rating = max(1, min(5, (int) ($_POST['rating'] ?? 5)));
$komentar = trim($_POST['komentar'] ?? '');
$redirectTo = $_POST['redirect_to'] ?? 'baca';

if ($idBuku <= 0 || $komentar === '') {
    redirect('../member/dashboard.php');
}

$buku = dbFetchOne($conn, "SELECT id_buku, tipe FROM buku WHERE id_buku = ?", 'i', [$idBuku]);
if (!$buku) {
    redirect('../member/dashboard.php');
}

$eligible = false;
if ($buku['tipe'] === 'ebook') {
    $eligible = (bool) dbFetchOne($conn, "SELECT id_riwayat FROM riwayat_baca WHERE id_user = ? AND id_buku = ?", 'ii', [$idUser, $idBuku]);
} else {
    $eligible = (bool) dbFetchOne($conn, "SELECT id_peminjaman FROM peminjaman WHERE id_user = ? AND id_buku = ? AND status = 'dikembalikan'", 'ii', [$idUser, $idBuku]);
}

if (!$eligible) {
    setFlash('warning', 'Anda harus membaca atau menyelesaikan peminjaman buku terlebih dahulu sebelum memberi ulasan.');
    redirect($redirectTo === 'detail' ? '../detail.php?id=' . $idBuku : '../member/baca.php?id=' . $idBuku);
}

$sudahUlas = dbFetchOne($conn, "SELECT id_ulasan FROM ulasan WHERE id_user = ? AND id_buku = ?", 'ii', [$idUser, $idBuku]);
if ($sudahUlas) {
    setFlash('info', 'Anda sudah memberikan ulasan untuk buku ini.');
} else {
    dbInsert(
        $conn,
        "INSERT INTO ulasan (id_user, id_buku, rating, komentar) VALUES (?, ?, ?, ?)",
        'iiis',
        [$idUser, $idBuku, $rating, $komentar]
    );
    setFlash('success', 'Ulasan berhasil disimpan.');
}

redirect($redirectTo === 'detail' ? '../detail.php?id=' . $idBuku : '../member/baca.php?id=' . $idBuku);
