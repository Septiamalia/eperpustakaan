<?php

session_start();
include '../config/koneksi.php';

$id_user = $_SESSION['id_user'];

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<title>Ulasan Saya</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f7fe;
}

.card-ulasan{
    border:none;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

</style>

</head>
<body>

<div class="container py-5">

    <div class="d-flex justify-content-between mb-4">

        <h2>
            ⭐ Ulasan Saya
        </h2>

        <a href="dashboard.php"
        class="btn btn-dark">

            Kembali

        </a>

    </div>

    <?php

    $query = mysqli_query($conn,"

    SELECT buku.judul,
    ulasan.rating,
    ulasan.komentar

    FROM ulasan

    JOIN buku
    ON ulasan.id_buku = buku.id_buku

    WHERE ulasan.id_user='$id_user'

    ORDER BY ulasan.id_ulasan DESC

    ");

    if(mysqli_num_rows($query) > 0){

    while($u = mysqli_fetch_assoc($query)){

    ?>

    <div class="card card-ulasan p-4 mb-4">

        <h5>

            <?= $u['judul'] ?>

        </h5>

        <div class="text-warning mb-2">

            <?= str_repeat("⭐",$u['rating']) ?>

        </div>

        <p class="text-muted mb-0">

            <?= $u['komentar'] ?>

        </p>

    </div>

    <?php } } else { ?>

    <div class="alert alert-light">

        Belum ada ulasan.

    </div>

    <?php } ?>

</div>

</body>
</html>