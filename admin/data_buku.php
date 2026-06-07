<?php

session_start();
include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){

    header("Location: ../login.php");
    exit;

}

$buku = mysqli_query($conn,"

SELECT buku.*,
kategori.nama_kategori

FROM buku

LEFT JOIN kategori
ON buku.id_kategori = kategori.id_kategori

ORDER BY id_buku DESC

");

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Data Buku</title>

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

.container-box{
    background:white;
    border-radius:35px;
    padding:45px;
    margin-top:50px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

.page-title{
    font-size:52px;
    font-weight:700;
    color:#111827;
}

.page-subtitle{
    color:#6b7280;
    margin-top:8px;
    margin-bottom:35px;
    font-size:18px;
}

.btn-custom{
    border:none;
    padding:14px 24px;
    border-radius:16px;
    font-weight:600;
    text-decoration:none;
    transition:0.3s;
}

.btn-dark-custom{
    background:#111827;
    color:white;
}

.btn-dark-custom:hover{
    background:black;
    color:white;
}

.btn-blue{
    background:#2563eb;
    color:white;
}

.btn-blue:hover{
    background:#1d4ed8;
    color:white;
}

.table{
    border-radius:20px;
    overflow:hidden;
}

.table thead{
    background:
    linear-gradient(
    135deg,
    #4e73df,
    #6c63ff
    );

    color:white;
}

.table thead th{
    padding:20px;
    font-size:20px;
    font-weight:600;
}

.table tbody td{
    padding:22px 20px;
    vertical-align:middle;
    font-size:18px;
}

.book-cover{
    width:75px;
    height:105px;
    object-fit:cover;
    border-radius:14px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.btn-action{
    border:none;
    padding:10px 16px;
    border-radius:12px;
    font-size:14px;
    font-weight:600;
    text-decoration:none;
    margin-right:8px;
}

.btn-edit{
    background:#facc15;
    color:black;
}

.btn-delete{
    background:#ef4444;
    color:white;
}

.btn-edit:hover{
    background:#eab308;
}

.btn-delete:hover{
    background:#dc2626;
}

.badge-kategori{
    background:#eef2ff;
    color:#4e73df;
    padding:8px 14px;
    border-radius:30px;
    font-size:14px;
    font-weight:600;
}

.top-action{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
    flex-wrap:wrap;
    gap:15px;
}

@media(max-width:768px){

    .container-box{
        padding:25px;
    }

    .page-title{
        font-size:36px;
    }

    .table thead th,
    .table tbody td{
        font-size:14px;
        padding:14px;
    }

}

</style>

</head>
<body>

<div class="container">

    <div class="container-box">

        <div class="top-action">

            <div>

                <div class="page-title">
                    Data Buku 📚
                </div>

                <div class="page-subtitle">
                    Daftar seluruh buku ePerpustakaan
                </div>

            </div>

            <div class="d-flex gap-3">

                <a
                href="dashboard.php"
                class="btn-custom btn-dark-custom">

                    Kembali

                </a>

                <a
                href="tambah_buku.php"
                class="btn-custom btn-blue">

                    <i class="fa-solid fa-plus"></i>
                    Tambah Buku

                </a>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Cover</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $no = 1;

                while($b = mysqli_fetch_assoc($buku)){

                ?>

                <tr>

                    <td>

                        <?= $no++ ?>

                    </td>

                    <td>

                        <img
                        src="../assets/img/<?= $b['cover'] ?>"
                        class="book-cover"
                        onerror="this.src='../assets/img/default.png'">

                    </td>

                    <td style="font-weight:600;">

                        <?= $b['judul'] ?>

                    </td>

                    <td>

                        <span class="badge-kategori">

                            <?= $b['nama_kategori'] ?>

                        </span>

                    </td>

                    <td>

                        <?= $b['tahun_terbit'] ?>

                    </td>

                    <td>

                        <?= $b['stok'] ?>

                    </td>

                    <td>

                        <div class="d-flex gap-2">

                            <a
                            href="edit_buku.php?id=<?= $b['id_buku'] ?>"
                            class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <a
                            href="hapus_buku.php?id=<?= $b['id_buku'] ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin hapus buku?')">

                                Hapus

                            </a>

                        </div>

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