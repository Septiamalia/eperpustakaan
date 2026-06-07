<?php

session_start();
include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){

    header("Location: ../login.php");
    exit;

}

if(isset($_POST['simpan'])){

    $judul = $_POST['judul'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];
    $kategori = $_POST['kategori'];

    // COVER
    $cover = $_FILES['cover']['name'];
    $tmp_cover = $_FILES['cover']['tmp_name'];

    move_uploaded_file(
        $tmp_cover,
        "../assets/img/" . $cover
    );

    // PDF
    $pdf = $_FILES['pdf']['name'];
    $tmp_pdf = $_FILES['pdf']['tmp_name'];

    move_uploaded_file(
        $tmp_pdf,
        "../assets/pdf/" . $pdf
    );

    mysqli_query($conn,"
    
        INSERT INTO buku
        (
            judul,
            tahun_terbit,
            stok,
            cover,
            file_pdf,
            id_kategori

        )

        VALUES

        (
            '$judul',
            '$tahun',
            '$stok',
            '$cover',
            '$pdf',
            '$kategori'
        )
    
    ");

    header("Location: data_buku.php");
    exit;

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Tambah Buku</title>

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

.form-card{
    background:white;
    border:none;
    border-radius:25px;
    padding:35px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

.form-title{
    font-size:38px;
    font-weight:700;
}

.form-control,
.form-select{
    border-radius:14px;
    padding:12px;
}

.btn-custom{
    border-radius:14px;
    padding:12px 20px;
    font-weight:500;
}

</style>

</head>
<body>

<div class="container py-5">

    <div class="form-card">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <div class="form-title">
                    Tambah Buku
                </div>

                <small class="text-muted">
                    Tambahkan koleksi buku baru
                </small>

            </div>

            <a href="dashboard.php"
            class="btn btn-dark btn-custom">

                <i class="fa-solid fa-arrow-left"></i>
                Kembali

            </a>

        </div>

        <form method="POST"
        enctype="multipart/form-data">

            <div class="mb-4">

                <label class="mb-2">
                    Judul Buku
                </label>

                <input
                type="text"
                name="judul"
                class="form-control"
                required>

            </div>

            <div class="row">

                <div class="col-md-6 mb-4">

                    <label class="mb-2">
                        Tahun Terbit
                    </label>

                    <input
                    type="number"
                    name="tahun"
                    class="form-control"
                    required>

                </div>

                <div class="col-md-6 mb-4">

                    <label class="mb-2">
                        Stok Buku
                    </label>

                    <input
                    type="number"
                    name="stok"
                    class="form-control"
                    required>

                </div>

            </div>

            <div class="mb-4">

                <label class="mb-2">
                    Kategori
                </label>

                <select
                name="kategori"
                class="form-select"
                required>

                    <option value="">
                        -- Pilih Kategori --
                    </option>

                    <?php

                    $kategori = mysqli_query($conn,
                    "SELECT * FROM kategori");

                    while($k = mysqli_fetch_assoc($kategori)){

                    ?>

                    <option value="<?= $k['id_kategori'] ?>">

                        <?= $k['nama_kategori'] ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-4">

                <label class="mb-2">
                    Upload Cover
                </label>

                <input
                type="file"
                name="cover"
                class="form-control"
                required>

            </div>

            <div class="mb-4">

                <label class="mb-2">
                    Upload PDF Buku
                </label>

                <input
                type="file"
                name="pdf"
                class="form-control"
                required>

            </div>

            <button
            type="submit"
            name="simpan"
            class="btn btn-primary btn-custom">

                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Buku

            </button>

        </form>

    </div>

</div>

</body>
</html>