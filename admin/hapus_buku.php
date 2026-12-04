<?php
include '../config/koneksi.php';
include '../config/functions.php';

cekAdmin('../login.php');

$id = (int) ($_GET['id'] ?? 0);
if ($id > 0) {
    dbExecute($conn, "DELETE FROM favorit WHERE id_buku = ?", 'i', [$id]);
    dbExecute($conn, "DELETE FROM buku WHERE id_buku = ?", 'i', [$id]);
}

redirect('data_buku.php');
