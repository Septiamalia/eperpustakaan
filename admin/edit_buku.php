<?php

session_start();
include '../config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT * FROM buku
WHERE id_buku='$id'
");

$data = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $judul = $_POST['judul'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];
    $kategori = $_POST['kategori'];

    mysqli_query($conn,"

    UPDATE buku SET

    judul='$judul',
    tahun_terbit='$tahun',
    stok='$stok',
    id_kategori='$kategori'

    WHERE id_buku='$id'

    ");

    header("Location: data_buku.php");

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <title>Edit Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body style="background:#f4f7fe;">

<div class="container mt-5">

    <div class="card p-4">

        <h3>Edit Buku</h3>

        <form method="POST">

            <div class="mb-3">

                <label>Judul Buku</label>

                <input
                type="text"
                name="judul"
                class="form-control"
                value="<?= $data['judul'] ?>"
                required>

            </div>

            <div class="mb-3">

                <label>Tahun Terbit</label>

                <input
                type="number"
                name="tahun"
                class="form-control"
                value="<?= $data['tahun_terbit'] ?>"
                required>

            </div>

            <div class="mb-3">

                <label>Stok</label>

                <input
                type="number"
                name="stok"
                class="form-control"
                value="<?= $data['stok'] ?>"
                required>

            </div>

            <div class="mb-3">

                <label>Kategori</label>

                <select
                name="kategori"
                class="form-control"
                required>

                <?php

                $kategori = mysqli_query($conn,
                "SELECT * FROM kategori");

                while($k = mysqli_fetch_assoc($kategori)){

                ?>

                <option
                value="<?= $k['id_kategori'] ?>"

                <?php
                if($k['id_kategori'] == $data['id_kategori']){
                    echo "selected";
                }
                ?>

                >

                    <?= $k['nama_kategori'] ?>

                </option>

                <?php } ?>

                </select>

            </div>

            <div class="d-flex gap-2 mt-3">

                <button
                type="submit"
                name="update"
                class="btn btn-primary">

                    Update Buku

                </button>

                <a
                href="data_buku.php"
                class="btn btn-dark">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>