<?php

include '../config/koneksi.php';

$id = $_GET['id'];


mysqli_query($conn,"DELETE FROM favorit WHERE id_buku='$id'");


mysqli_query($conn,"DELETE FROM buku WHERE id_buku='$id'");

header("Location: data_buku.php");

?>