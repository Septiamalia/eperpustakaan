<?php

session_start();
include '../config/koneksi.php';

$id_user = $_SESSION['id_user'];

$id_buku = $_POST['id_buku'];

$halaman =
isset($_POST['halaman'])
? $_POST['halaman']
: 1;

$progres = $halaman * 5;

if($progres > 100){

    $progres = 100;

}

$cek = mysqli_query($conn,"

SELECT *
FROM riwayat_baca

WHERE id_user='$id_user'
AND id_buku='$id_buku'

");

if(mysqli_num_rows($cek) > 0){

    mysqli_query($conn,"

    UPDATE riwayat_baca SET

    progres='$progres',
    halaman_terakhir='$halaman',
    updated_at=NOW()

    WHERE id_user='$id_user'
    AND id_buku='$id_buku'

    ");

}else{

    mysqli_query($conn,"

    INSERT INTO riwayat_baca
    (
        id_user,
        id_buku,
        halaman_terakhir,
        progres
    )

    VALUES

    (
        '$id_user',
        '$id_buku',
        '$halaman',
        '$progres'
    )

    ");

}

?>