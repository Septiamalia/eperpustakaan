<?php

session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['role'])){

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

<title>Dashboard Member</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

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

.navbar-custom{
    background:white;
    padding:20px 30px;
    border-radius:25px;
    margin-bottom:35px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.logo{
    font-size:28px;
    font-weight:700;
    color:#4e73df;
}

.search-box{
    width:300px;
    border-radius:12px;
    padding:10px;
}

.hero{
    background:
    linear-gradient(
    135deg,
    #4e73df,
    #6c63ff
    );

    border-radius:25px;
    padding:45px;
    color:white;
    margin-bottom:40px;

    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.hero h1{
    font-weight:700;
    font-size:42px;
}

.hero p{
    opacity:0.9;
    font-size:18px;
}

.stats-card{
    background:white;
    border-radius:20px;
    padding:20px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.stats-card h3{
    font-weight:700;
    color:#4e73df;
}

.card-book{
    border:none;
    border-radius:25px;
    overflow:hidden;
    transition:0.3s;
    box-shadow:0 8px 20px rgba(0,0,0,0.06);
    background:white;
    padding-bottom:10px;
    height:100%;
    max-width: 250px;
    margin: 0 auto;
}

.card-book:hover{
    transform:
    translateY(-8px);
}

.card-body{
    padding:20px;
}

.card-book img {
    height: 200px; 
    width: 100%;
    object-fit: contain; 
    background-color: #f8f9fa; 
    padding: 10px; 
}

.book-title{
    font-size:14px;
    font-weight:600;
    min-height:35px;
}

.kategori-title{
    font-size:28px;
    font-weight:700;
    margin-bottom:25px;
    margin-top:50px;
    color:#111827;
}

.btn-custom{
    font-size:13px;
    border-radius:12px;
    padding:10px;
}

.empty-text{
    color:gray;
    font-size:14px;
}

.not-found{
    background:white;
    padding:50px;
    border-radius:25px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.not-found img{
    width:130px;
}

.progress{
    height:10px;
    border-radius:20px;
}

.progress-bar{
    background:#4e73df;
}

.carousel img{
    object-fit:cover;
}

</style>

</head>
<body>

<div class="container-fluid p-4">

    <div id="carouselExample"
    class="carousel slide mb-5"
    data-bs-ride="carousel">

    <div class="carousel-inner">

    <?php

    $trend = mysqli_query($conn,"
    SELECT *
    FROM buku
    ORDER BY RAND()
    LIMIT 3
    ");

    $no = 1;

    while($t = mysqli_fetch_assoc($trend)){

    ?>

    <div class="carousel-item
    <?= $no == 1 ? 'active' : '' ?>">

    <div class="hero">

    <div class="row align-items-center">

    <div class="col-md-7">

    <h1>

    <?= $t['judul'] ?>

    </h1>

    <p>

    Buku trending minggu ini 🔥

    </p>

    <a
    href="baca.php?id=<?= $t['id_buku'] ?>"
    class="btn btn-light btn-lg mt-3">

    Baca Sekarang

    </a>

    </div>

    <div class="col-md-5 text-center">

    <img
    src="../assets/img/<?= $t['cover'] ?>"

    style="
    height:200px;
    border-radius:15px;
    box-shadow:
    0 10px 15px rgba(0,0,0,0.2);
    object-fit:cover;">

    </div>

    </div>

    </div>

    </div>

    <?php $no++; } ?>

    </div>

    <button
    class="carousel-control-prev"
    type="button"
    data-bs-target="#carouselExample"
    data-bs-slide="prev">

    <span
    class="carousel-control-prev-icon">
    </span>

    </button>

    <button
    class="carousel-control-next"
    type="button"
    data-bs-target="#carouselExample"
    data-bs-slide="next">

    <span
    class="carousel-control-next-icon">
    </span>

    </button>

    </div>

    <div class="row mb-4">

        <div class="col-md-4 mb-3">

            <div class="stats-card">

                <h3>

                    <?php

                    echo mysqli_num_rows(
                    mysqli_query($conn,"
                    SELECT * FROM buku
                    ")
                    );

                    ?>

                </h3>

                <p>Total Buku</p>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="stats-card">

                <h3>

                    <?php

                    echo mysqli_num_rows(
                    mysqli_query($conn,"
                    SELECT * FROM favorit
                    ")
                    );

                    ?>

                </h3>

                <p>Total Favorit</p>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="stats-card">

                <h3>

                    <?php

                    echo mysqli_num_rows(
                    mysqli_query($conn,"
                    SELECT * FROM ulasan
                    ")
                    );

                    ?>

                </h3>

                <p>Total Ulasan</p>

            </div>

        </div>

    </div>

    <div class="navbar-custom d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>

            <div class="logo">
                ePerpustakaan
            </div>

            <small>
                Halo,
                <?= $_SESSION['nama'] ?>
            </small>

        </div>

        <div class="d-flex gap-2 align-items-center flex-wrap">

            <input
            type="text"
            id="search"
            class="form-control search-box"
            placeholder="Cari buku...">

            <a href="favorit.php"
            class="btn btn-dark btn-sm">

                <i class="fa-solid fa-heart"></i>
                Favorit Saya

            </a>

            <a href="ulasan_saya.php"
            class="btn btn-warning btn-sm text-white">

                <i class="fa-solid fa-star"></i>
                Ulasan Saya

            </a>

            <a href="../logout.php"
            class="btn btn-danger btn-sm">

                Logout

            </a>

        </div>

    </div>

    <h3 class="kategori-title">
    Continue Reading
</h3>

<div class="row mb-5">

<?php

$id_user = $_SESSION['id_user'];

$lanjut = mysqli_query($conn,"

SELECT 
riwayat_baca.*,
buku.judul,
buku.cover

FROM riwayat_baca

JOIN buku
ON riwayat_baca.id_buku = buku.id_buku

WHERE riwayat_baca.id_user='$id_user'

GROUP BY riwayat_baca.id_buku

ORDER BY riwayat_baca.updated_at DESC

LIMIT 4

");

if(mysqli_num_rows($lanjut) > 0){

while($l = mysqli_fetch_assoc($lanjut)){

?>

<div class="col-lg-3 col-md-4 col-sm-6 mb-4">

    <div class="card card-book h-100">

        <img
        src="../assets/img/<?= $l['cover'] ?>"
        class="card-img-top"

        onerror="this.src='../assets/img/default.png'">

        <div class="card-body d-flex flex-column">

            <div class="book-title">

                <?= $l['judul'] ?>

            </div>

            <div class="progress mt-3 mb-2">

                <div
                class="progress-bar"

                role="progressbar"

                style="width: <?= $l['progres'] ?>%">

                </div>

            </div>

            <small class="text-muted mb-3">

                <?= $l['progres'] ?>%
                selesai dibaca

            </small>

            <a
            href="baca.php?id=<?= $l['id_buku'] ?>"
            class="btn btn-primary btn-sm btn-custom mt-auto">

                <i class="fa-solid fa-book-open"></i>
                Lanjut Baca

            </a>

        </div>

    </div>

</div>

<?php } } else { ?>

<div class="col-12">

    <div class="alert alert-light rounded-4 p-4">

        Belum ada riwayat membaca.

    </div>

</div>

<?php } ?>

</div>

    <div id="hasil-search">

    <?php

    $kategori = mysqli_query($conn,
    "SELECT * FROM kategori");

    while($kat = mysqli_fetch_assoc($kategori)){

    ?>

    <h3 class="kategori-title">

        <?= $kat['nama_kategori'] ?>

    </h3>

    <div class="row">

    <?php

    $id_kategori = $kat['id_kategori'];

    $buku = mysqli_query($conn,"

    SELECT * FROM buku

    WHERE id_kategori='$id_kategori'

    LIMIT 5

    ");

    if(mysqli_num_rows($buku) == 0){

        echo "<p class='empty-text'>Belum ada buku.</p>";

    }

    while($data = mysqli_fetch_assoc($buku)){

    ?>

    <div class="col-lg-4 col-md-6 col-sm-6 mb-4">

        <div class="card card-book h-100">

            <img

            src="../assets/img/<?=
            trim($data['cover'])
            ?>"

            class="card-img-top"

            onerror="this.src='../assets/img/default.png'">

            <div class="card-body d-flex flex-column">

                <div class="book-title">

                    <?= $data['judul'] ?>

                </div>

                <small class="text-muted mb-2">

                    <?= $data['tahun_terbit'] ?>

                </small>

                <?php

                $id_buku = $data['id_buku'];

                $rating = mysqli_query($conn,"
                SELECT AVG(rating) as rata
                FROM ulasan
                WHERE id_buku='$id_buku'
                ");

                $r = mysqli_fetch_assoc($rating);

                ?>

                <small class="text-warning mb-3">

                    ⭐
                    <?= round($r['rata'],1) ?: 0 ?>

                </small>

                <div class="mt-auto d-grid gap-2">

                    <a
                    href="baca.php?id=<?= $data['id_buku'] ?>"
                    class="btn btn-primary btn-sm btn-custom">

                        <i class="fa-solid fa-book-open"></i>
                        Baca Buku

                    </a>

                    <button
                    onclick="favorit(<?= $data['id_buku'] ?>)"
                    class="btn btn-outline-danger btn-sm btn-custom">

                        <i class="fa-solid fa-heart"></i>
                        Favorit

                    </button>

                </div>

            </div>

        </div>

    </div>

    <?php } ?>

    </div>

    <?php } ?>

    </div>

</div>

<script>

function favorit(id_buku){

    fetch('../api/favorit.php',{

        method:'POST',

        headers:{
            'Content-Type':'application/x-www-form-urlencoded'
        },

        body:'id_buku=' + id_buku

    })

    .then(response => response.text())

    .then(data => {

        alert(data);

    });

}

const hasilSearch =
document.getElementById('hasil-search');

const isiAwal =
hasilSearch.innerHTML;

document
.getElementById('search')

.addEventListener('keyup', function(){

    let keyword =
    this.value.trim();

    if(keyword == ''){

        hasilSearch.innerHTML =
        isiAwal;

        return;

    }

    fetch('../api/search.php?keyword=' + keyword)

    .then(response => response.text())

    .then(data => {

        hasilSearch.innerHTML =
        data;

    });

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>