<?php

include '../config/koneksi.php';

$keyword = trim($_GET['keyword']);

if($keyword == ''){
    exit;
}

$query = mysqli_query($conn,"

SELECT *

FROM buku

WHERE judul LIKE '%$keyword%'

");

if(mysqli_num_rows($query) > 0){

?>

<h3 class="kategori-title mb-4">

    Hasil Pencarian

</h3>

<div class="row">

<?php while($data = mysqli_fetch_assoc($query)){ ?>

<div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">

    <div class="card card-book h-100">

        <img

        src="../assets/img/<?=
        trim($data['cover'])
        ?>"

        class="card-img-top"

        style="height:260px;object-fit:cover;"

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
                class="btn btn-primary btn-sm">

                    <i class="fa-solid fa-book-open"></i>
                    Baca Buku

                </a>

                <button
                onclick="favorit(<?= $data['id_buku'] ?>)"
                class="btn btn-outline-danger btn-sm">

                    ❤️ Favorit

                </button>

            </div>

        </div>

    </div>

</div>

<?php } ?>

</div>

<?php

}else{

?>

<div class="not-found">

    <img
    src="https://cdn-icons-png.flaticon.com/512/7486/7486740.png"
    width="120">

    <h4 class="mt-4">

        Buku tidak ditemukan

    </h4>

    <p class="text-muted">

        Coba cari dengan keyword lain.

    </p>

</div>

<?php } ?>