<?php

require('../fpdf/fpdf.php');
include '../config/koneksi.php';

$pdf = new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial','B',18);

$pdf->Cell(190,10,'Laporan Buku Favorit Member',0,1,'C');

$pdf->Ln(10);

$pdf->SetFont('Arial','B',11);

$pdf->Cell(10,10,'No',1);
$pdf->Cell(60,10,'Member',1);
$pdf->Cell(90,10,'Buku Favorit',1);
$pdf->Cell(30,10,'Status',1);

$pdf->Ln();

$pdf->SetFont('Arial','',11);

$no = 1;

$query = mysqli_query($conn,"

SELECT users.nama,
buku.judul

FROM favorit

JOIN users
ON favorit.id_user = users.id_user

JOIN buku
ON favorit.id_buku = buku.id_buku

ORDER BY favorit.id_favorit DESC

");

while($data = mysqli_fetch_assoc($query)){

    $pdf->Cell(10,10,$no++,1);

    $pdf->Cell(60,10,
    $data['nama'],1);

    $pdf->Cell(90,10,
    substr($data['judul'],0,40),1);

    $pdf->Cell(30,10,
    'Favorit',1);

    $pdf->Ln();

}

$pdf->Output();

?>