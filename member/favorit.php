<?php

session_start();
include '../config/koneksi.php';

$id_user = $_SESSION['id_user'];

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<title>Favorit Saya</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body style="background:#f4f7fe;">

<div class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        Buku Favorit ❤️
    </h2>

    <a
    href="dashboard.php"
    class="btn btn-dark">

        ← Kembali

    </a>

</div>

<div class="row">

<?php

$query = mysqli_query($conn,"

SELECT * FROM favorit

JOIN buku
ON favorit.id_buku = buku.id_buku

WHERE favorit.id_user='$id_user'

");

while($data = mysqli_fetch_assoc($query)){

?>

<div class="col-md-3 mb-4">

    <div class="card">

        <img
        src="../assets/img/<?= $data['cover'] ?>"
        height="250"
        style="object-fit:cover;">

        <div class="card-body">

            <h5>
                <?= $data['judul'] ?>
            </h5>

            <a
            href="baca.php?id=<?= $data['id_buku'] ?>"
            class="btn btn-primary w-100">

                Baca Buku

            </a>

        </div>

    </div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>