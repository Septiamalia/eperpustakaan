<?php

session_start();
include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){

    header("Location: ../login.php");
    exit;

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Data Favorit</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
    font-family:'Poppins',sans-serif;
}

body{
    background:
    linear-gradient(
    to right,
    #eef2ff,
    #f8fafc
    );
}

.container-custom{
    padding:40px;
}

.card-custom{
    background:white;
    border-radius:25px;
    padding:30px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

.title{
    font-size:28px;
    font-weight:700;
}

.table th{
    background:#ef4444;
    color:white;
}

.btn-custom{
    border-radius:12px;
}

.cover{
    width:60px;
    height:80px;
    object-fit:cover;
    border-radius:10px;
}

</style>

</head>
<body>

<div class="container-custom">

    <div class="card-custom">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <div class="title">

                    Data Favorit ❤️

                </div>

                <small class="text-muted">

                    Buku favorit yang disimpan member

                </small>

            </div>

            <div class="d-flex gap-2">

                <a href="dashboard.php"
                class="btn btn-dark btn-custom">

                    Kembali

                </a>

                <a href="export_favorit.php"
                class="btn btn-danger btn-custom">

                    <i class="fa-solid fa-file-pdf"></i>
                    Export PDF

                </a>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Cover</th>
                        <th>Member</th>
                        <th>Judul Buku</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $no = 1;

                $favorit = mysqli_query($conn,"

                SELECT users.nama,
                buku.judul,
                buku.cover

                FROM favorit

                JOIN users
                ON favorit.id_user = users.id_user

                JOIN buku
                ON favorit.id_buku = buku.id_buku

                ORDER BY favorit.id_favorit DESC

                ");

                while($f = mysqli_fetch_assoc($favorit)){

                ?>

                <tr>

                    <td>

                        <?= $no++ ?>

                    </td>

                    <td>

                        <img
                        src="../assets/img/<?= $f['cover'] ?>"
                        class="cover">

                    </td>

                    <td>

                        <?= $f['nama'] ?>

                    </td>

                    <td>

                        ❤️ <?= $f['judul'] ?>

                    </td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>