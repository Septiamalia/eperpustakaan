<?php

session_start();
include '../config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT * FROM buku
WHERE id_buku='$id'
");

$data = mysqli_fetch_assoc($query);

$pdf = trim($data['file_pdf']);

$id_user = $_SESSION['id_user'];

$cek_progress = mysqli_query($conn,"

SELECT *
FROM riwayat_baca

WHERE id_user='$id_user'
AND id_buku='$id'

");

$progress_data = mysqli_fetch_assoc($cek_progress);

$halaman = 1;

if($progress_data){

    $halaman = $progress_data['halaman_terakhir'];

}

$rating_query = mysqli_query($conn,"
SELECT AVG(rating) as rata,
COUNT(id_ulasan) as total
FROM ulasan
WHERE id_buku='$id'
");

$rating_data = mysqli_fetch_assoc($rating_query);

$rata_rating = round($rating_data['rata'],1);
$total_ulasan = $rating_data['total'];

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
<?= $data['judul'] ?>
</title>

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

.topbar{
    background:white;
    padding:25px 30px;
    border-radius:25px;
    margin-bottom:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.book-info{
    display:flex;
    gap:20px;
    align-items:center;
}

.book-cover{
    width:100px;
    height:145px;
    object-fit:cover;
    border-radius:18px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.book-title{
    font-size:30px;
    font-weight:700;
    color:#111827;
}

.book-year{
    color:gray;
    margin-top:5px;
}

.rating-box{
    margin-top:12px;
    background:#fff7ed;
    display:inline-block;
    padding:8px 14px;
    border-radius:12px;
    font-size:14px;
    font-weight:600;
    color:#f59e0b;
}

.reader-card{
    background:white;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
    margin-bottom:40px;
}

.reader{
    width:100%;
    height:90vh;
    border:none;
}

.section-title{
    font-size:28px;
    font-weight:700;
    margin-bottom:25px;
    color:#111827;
}

.review-form{
    background:white;
    padding:30px;
    border-radius:25px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
    margin-bottom:30px;
}

.review-card{
    background:white;
    border:none;
    border-radius:20px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
    margin-bottom:20px;
}

.review-name{
    font-weight:600;
    font-size:16px;
}

.review-rating{
    color:#f59e0b;
    font-size:15px;
}

.review-comment{
    margin-top:12px;
    color:#374151;
}

.btn-custom{
    border-radius:12px;
    padding:10px 20px;
    font-weight:500;
}

textarea{
    resize:none;
    border-radius:14px !important;
}

select{
    border-radius:14px !important;
}

@media(max-width:768px){

    .book-info{
        flex-direction:column;
        align-items:flex-start;
    }

    .book-title{
        font-size:24px;
    }

    .reader{
        height:75vh;
    }

}

</style>

</head>
<body>

<div class="container py-4">

    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div class="book-info">

            <img
            src="../assets/img/<?= $data['cover'] ?>"
            class="book-cover"

            onerror="this.src='../assets/img/default.png'">

            <div>

                <div class="book-title">

                    <?= $data['judul'] ?>

                </div>

                <div class="book-year">

                    Tahun Terbit:
                    <?= $data['tahun_terbit'] ?>

                </div>

                <div class="rating-box">

                    ⭐ <?= $rata_rating ?: 0 ?>

                    •

                    <?= $total_ulasan ?>
                    ulasan

                </div>

            </div>

        </div>

        <div class="d-flex gap-2">

            <button
            onclick="fullscreenPDF()"
            class="btn btn-primary btn-custom">

                <i class="fa-solid fa-expand"></i>
                Fullscreen

            </button>

            <a
            href="dashboard.php"
            class="btn btn-dark btn-custom">

                ← Kembali

            </a>

        </div>

    </div>

    <div class="alert alert-info">
    Halaman terakhir:
    <?= $halaman ?>
    </div>

    <div class="reader-card">

        <iframe

        id="pdfViewer"

        src="../assets/pdf/<?= $pdf ?>#toolbar=0&page=<?= $halaman ?>"

        class="reader">

        </iframe>

    </div>

    <h3 class="section-title">

        ⭐ Rating & Ulasan

    </h3>

    <div class="review-form">

        <form
        action="../api/ulasan.php"
        method="POST">

            <input
            type="hidden"
            name="id_buku"
            value="<?= $id ?>">

            <div class="mb-3">

                <label class="mb-2 fw-semibold">

                    Rating

                </label>

                <select
                name="rating"
                class="form-control"
                required>

                    <option value="5">
                        ⭐⭐⭐⭐⭐ Sangat Bagus
                    </option>

                    <option value="4">
                        ⭐⭐⭐⭐ Bagus
                    </option>

                    <option value="3">
                        ⭐⭐⭐ Lumayan
                    </option>

                    <option value="2">
                        ⭐⭐ Kurang
                    </option>

                    <option value="1">
                        ⭐ Buruk
                    </option>

                </select>

            </div>

            <div class="mb-3">

                <label class="mb-2 fw-semibold">

                    Komentar

                </label>

                <textarea
                name="komentar"
                class="form-control"
                rows="4"
                placeholder="Tulis pendapatmu tentang buku ini..."
                required></textarea>

            </div>

            <button
            class="btn btn-primary btn-custom">

                <i class="fa-solid fa-paper-plane"></i>
                Kirim Ulasan

            </button>

        </form>

    </div>

    <?php

    $ulasan = mysqli_query($conn,"

    SELECT *

    FROM ulasan

    JOIN users
    ON ulasan.id_user = users.id_user

    WHERE id_buku='$id'

    ORDER BY id_ulasan DESC

    ");

    ?>

    <?php if(mysqli_num_rows($ulasan) > 0){ ?>

        <?php while($u = mysqli_fetch_assoc($ulasan)){ ?>

        <div class="review-card">

            <div class="d-flex justify-content-between align-items-center">

                <div class="review-name">

                    <?= $u['nama'] ?>

                </div>

                <div class="review-rating">

                    <?= str_repeat("⭐",$u['rating']) ?>

                </div>

            </div>

            <div class="review-comment">

                <?= $u['komentar'] ?>

            </div>

        </div>

        <?php } ?>

    <?php } else { ?>

        <div class="alert alert-light rounded-4 p-4">

            Belum ada ulasan untuk buku ini.

        </div>

    <?php } ?>

</div>

<script>

function fullscreenPDF(){

    let iframe =
    document.getElementById('pdfViewer');

    if(iframe.requestFullscreen){

        iframe.requestFullscreen();

    }

}

</script>

<script>

let halamanSekarang =
<?= $halaman ?>;

setInterval(() => {

halamanSekarang++;

if(halamanSekarang > 20){

    halamanSekarang = 20;

}

fetch('../api/progress.php',{

method:'POST',

headers:{
'Content-Type':
'application/x-www-form-urlencoded'
},

body:
'id_buku=<?= $id ?>'
+ '&halaman=' + halamanSekarang

});

},10000);

</script>

</body>
</html>