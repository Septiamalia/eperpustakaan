<?php

session_start();

include '../config/koneksi.php';

if(!isset($_SESSION['id_user'])){

    die("Silakan login");

}

$id_user = $_SESSION['id_user'];

$id_buku = $_GET['id'];

$tanggal_pinjam = date('Y-m-d');

$tanggal_kembali = date(
'Y-m-d',
strtotime('+7 days')
);

$cek = mysqli_query($conn,"

SELECT *

FROM peminjaman

WHERE id_user='$id_user'
AND id_buku='$id_buku'
AND status='dipinjam'

");

if(mysqli_num_rows($cek) > 0){

    echo "
    <script>
    alert('Buku sudah dipinjam');
    window.location='../member/dashboard.php';
    </script>
    ";

    exit;

}

$query = mysqli_query($conn,"

INSERT INTO peminjaman

(
    id_user,
    id_buku,
    tanggal_pinjam,
    tanggal_kembali,
    status
)

VALUES

(
    '$id_user',
    '$id_buku',
    '$tanggal_pinjam',
    '$tanggal_kembali',
    'dipinjam'
)

");

if($query){

    echo "
    <script>
    alert('Berhasil meminjam buku 📚');
    window.location='../member/dashboard.php';
    </script>
    ";

} else {

    echo mysqli_error($conn);

}

?>