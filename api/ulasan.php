<?php

session_start();

include '../config/koneksi.php';

$id_user = $_SESSION['id_user'];

$id_buku = $_POST['id_buku'];

$rating = $_POST['rating'];

$komentar = $_POST['komentar'];

$query = mysqli_query($conn,"

INSERT INTO ulasan

(
    id_user,
    id_buku,
    rating,
    komentar
)

VALUES

(
    '$id_user',
    '$id_buku',
    '$rating',
    '$komentar'
)

");

if($query){

    header("Location: ../member/baca.php?id=$id_buku");

} else {

    echo mysqli_error($conn);

}

?>