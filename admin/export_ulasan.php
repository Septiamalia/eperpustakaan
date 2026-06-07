<?php

require('../fpdf/fpdf.php');
include '../config/koneksi.php';

$pdf = new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial','B',18);

$pdf->Cell(190,10,'Laporan Data Ulasan',0,1,'C');

$pdf->Ln(10);

$pdf->SetFont('Arial','B',11);

$pdf->Cell(10,10,'No',1);
$pdf->Cell(45,10,'Member',1);
$pdf->Cell(65,10,'Buku',1);
$pdf->Cell(20,10,'Rate',1);
$pdf->Cell(50,10,'Komentar',1);

$pdf->Ln();

$pdf->SetFont('Arial','',10);

$no = 1;

$query = mysqli_query($conn,"

SELECT users.nama,
buku.judul,
ulasan.rating,
ulasan.komentar

FROM ulasan

JOIN users
ON ulasan.id_user = users.id_user

JOIN buku
ON ulasan.id_buku = buku.id_buku

ORDER BY id_ulasan DESC

");

while($data = mysqli_fetch_assoc($query)){

    $pdf->Cell(10,10,$no++,1);

    $pdf->Cell(45,10,$data['nama'],1);

    $pdf->Cell(65,10,
    substr($data['judul'],0,25),1);

    $pdf->Cell(20,10,
    $data['rating'],1);

    $pdf->Cell(50,10,
    substr($data['komentar'],0,25),1);

    $pdf->Ln();

}

$pdf->Output();

?>