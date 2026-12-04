<?php
include '../config/koneksi.php';
include '../config/functions.php';

if (!isset($_SESSION['id_user'])) {
    http_response_code(401);
    echo 'Silakan login terlebih dahulu.';
    exit;
}

$idUser = (int) $_SESSION['id_user'];
$idBuku = (int) ($_POST['id_buku'] ?? 0);

if ($idBuku <= 0) {
    echo 'Buku tidak valid.';
    exit;
}

$cek = dbFetchOne(
    $conn,
    "SELECT id_favorit FROM favorit WHERE id_user = ? AND id_buku = ?",
    'ii',
    [$idUser, $idBuku]
);

if ($cek) {
    echo 'Buku sudah ada di daftar favorit.';
} else {
    dbInsert(
        $conn,
        "INSERT INTO favorit (id_user, id_buku) VALUES (?, ?)",
        'ii',
        [$idUser, $idBuku]
    );
    echo 'Berhasil ditambahkan ke favorit.';
}
