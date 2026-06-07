<?php

session_start();

include '../config/koneksi.php';

if(!isset($_SESSION['id_user'])){

    echo "Silakan login";
    exit;

}

$id_user = $_SESSION['id_user'];
$id_buku = $_POST['id_buku'];

$cek = mysqli_query($conn,"

SELECT *

FROM favorit

WHERE id_user='$id_user'
AND id_buku='$id_buku'

");

if(mysqli_num_rows($cek) > 0){

    echo "Sudah ada di favorit ❤️";

} else {

    mysqli_query($conn,"

    INSERT INTO favorit
    (id_user,id_buku)

    VALUES

    ('$id_user','$id_buku')

    ");

    echo "Berhasil ditambahkan ❤️";

}

?>