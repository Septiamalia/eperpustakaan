<?php

session_start();
include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){

    header("Location: ../login.php");
    exit;

}

$total_buku =
mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM buku
")
);

$total_member =
mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM users
WHERE role='member'
")
);

$total_ulasan =
mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM ulasan
")
);

$total_favorit =
mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM favorit
")
);

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

.sidebar{
    width:260px;
    min-height:100vh;
    background:white;
    position:fixed;
    padding:30px 20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.logo{
    font-size:28px;
    font-weight:700;
    color:#4e73df;
    margin-bottom:40px;
}

.menu a{
    display:block;
    text-decoration:none;
    padding:14px 18px;
    border-radius:14px;
    color:#374151;
    margin-bottom:12px;
    transition:0.3s;
    font-weight:500;
}

.menu a:hover{
    background:#4e73df;
    color:white;
}

.content{
    margin-left:280px;
    padding:35px;
}

.topbar{
    background:white;
    padding:25px 30px;
    border-radius:25px;
    margin-bottom:35px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.topbar h2{
    font-weight:700;
}

.card-stats{
    background:white;
    border-radius:25px;
    padding:25px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
    transition:0.3s;
}

.card-stats:hover{
    transform:translateY(-5px);
}

.icon-box{
    width:60px;
    height:60px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
    color:white;
}

.icon-blue{
    background:#4e73df;
}

.icon-green{
    background:#10b981;
}

.icon-orange{
    background:#f59e0b;
}

.icon-red{
    background:#ef4444;
}

.stats-title{
    color:gray;
    margin-top:15px;
}

.stats-value{
    font-size:32px;
    font-weight:700;
}

.chart-card{
    background:white;
    border-radius:25px;
    padding:30px;
    margin-top:35px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

.chart-title{
    font-size:24px;
    font-weight:700;
    margin-bottom:20px;
}

.table-card{
    background:white;
    border-radius:25px;
    padding:30px;
    margin-top:35px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

.table img{
    width:50px;
    height:70px;
    object-fit:cover;
    border-radius:10px;
}

</style>

</head>
<body>

<div class="sidebar">

    <div class="logo">
        ePerpustakaan
    </div>

    <div class="menu">

        <a href="dashboard.php">

            <i class="fa-solid fa-chart-line"></i>
            Dashboard

        </a>

        <a href="tambah_buku.php">

            <i class="fa-solid fa-plus"></i>
            Tambah Buku

        </a>

        <a href="data_buku.php">

            <i class="fa-solid fa-book"></i>
            Data Buku

        </a>

        <a href="data_member.php">

            <i class="fa-solid fa-users"></i>
            Data Member

        </a>

        <a href="data_ulasan.php">

            <i class="fa-solid fa-star"></i>
            Data Ulasan

        </a>

        <a href="data_favorit.php">

            <i class="fa-solid fa-heart"></i>
            Data Favorit

        </a>

        <a href="../logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>
            Logout

        </a>

    </div>

</div>

<div class="content">

    <div class="topbar">

        <h2>
            Dashboard Admin 📊
        </h2>

        <p class="text-muted mb-0">

            Selamat datang,
            <?= $_SESSION['nama'] ?>

        </p>

    </div>

    <div class="row">

        <div class="col-md-3 mb-4">

            <div class="card-stats">

                <div class="icon-box icon-blue">

                    <i class="fa-solid fa-book"></i>

                </div>

                <div class="stats-title">

                    Total Buku

                </div>

                <div class="stats-value">

                    <?= $total_buku ?>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card-stats">

                <div class="icon-box icon-green">

                    <i class="fa-solid fa-users"></i>

                </div>

                <div class="stats-title">

                    Member

                </div>

                <div class="stats-value">

                    <?= $total_member ?>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card-stats">

                <div class="icon-box icon-orange">

                    <i class="fa-solid fa-star"></i>

                </div>

                <div class="stats-title">

                    Ulasan

                </div>

                <div class="stats-value">

                    <?= $total_ulasan ?>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card-stats">

                <div class="icon-box icon-red">

                    <i class="fa-solid fa-heart"></i>

                </div>

                <div class="stats-title">

                    Favorit

                </div>

                <div class="stats-value">

                    <?= $total_favorit ?>

                </div>

            </div>

        </div>

    </div>

    <div class="chart-card">

        <div class="chart-title">

            Statistik Kategori Buku

        </div>

        <canvas id="myChart"></canvas>

    </div>

    <div class="table-card">

        <div class="chart-title">

            Buku Terbaru

        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>Cover</th>
                        <th>Judul</th>
                        <th>Tahun</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $buku = mysqli_query($conn,"
                SELECT *
                FROM buku
                ORDER BY id_buku DESC
                LIMIT 5
                ");

                while($b = mysqli_fetch_assoc($buku)){

                ?>

                <tr>

                    <td>

                        <img
                        src="../assets/img/<?= $b['cover'] ?>">

                    </td>

                    <td>

                        <?= $b['judul'] ?>

                    </td>

                    <td>

                        <?= $b['tahun_terbit'] ?>

                    </td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

<?php

$chart = mysqli_query($conn,"

SELECT kategori.nama_kategori,
COUNT(buku.id_buku) as total

FROM kategori

LEFT JOIN buku
ON kategori.id_kategori = buku.id_kategori

GROUP BY kategori.id_kategori

LIMIT 10

");

$label = [];
$data = [];

while($c = mysqli_fetch_assoc($chart)){

    $label[] = $c['nama_kategori'];
    $data[] = $c['total'];

}

?>

<script>

const ctx =
document.getElementById('myChart');

new Chart(ctx, {

type: 'line',

data: {

labels:
<?= json_encode($label) ?>,

datasets: [{

label: 'Jumlah Buku',

data:
<?= json_encode($data) ?>,

borderWidth:4,

tension:0.4,

fill:true

}]

},

options:{

responsive:true,

plugins:{

legend:{
display:true
}

},

scales:{

y:{

beginAtZero:true,

max:10,

ticks:{

stepSize:2

}

}

}

}

});

</script>

</body>
</html>