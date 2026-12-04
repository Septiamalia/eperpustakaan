<?php
include '../config/koneksi.php';
include '../config/functions.php';

if (!isset($_SESSION['id_user'])) {
    http_response_code(401);
    exit;
}

$idUser = (int) $_SESSION['id_user'];
$idBuku = (int) ($_POST['id_buku'] ?? 0);
$halaman = max(1, (int) ($_POST['halaman'] ?? 1));

if ($idBuku <= 0) {
    exit;
}

$progres = min(100, $halaman * 5);

$cek = dbFetchOne(
    $conn,
    "SELECT id_riwayat FROM riwayat_baca WHERE id_user = ? AND id_buku = ?",
    'ii',
    [$idUser, $idBuku]
);

if ($cek) {
    dbExecute(
        $conn,
        "UPDATE riwayat_baca SET progres = ?, halaman_terakhir = ?, updated_at = NOW() WHERE id_user = ? AND id_buku = ?",
        'iiii',
        [$progres, $halaman, $idUser, $idBuku]
    );
} else {
    dbInsert(
        $conn,
        "INSERT INTO riwayat_baca (id_user, id_buku, halaman_terakhir, progres) VALUES (?, ?, ?, ?)",
        'iiii',
        [$idUser, $idBuku, $halaman, $progres]
    );
}
