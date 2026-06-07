<?php

require('../fpdf/fpdf.php');
include '../config/koneksi.php';

$pdf = new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial','B',18);

$pdf->Cell(190,10,'Laporan Data Member',0,1,'C');

$pdf->Ln(10);

$pdf->SetFont('Arial','B',12);

$pdf->Cell(10,10,'No',1);
$pdf->Cell(70,10,'Nama',1);
$pdf->Cell(70,10,'Email',1);
$pdf->Cell(40,10,'Role',1);

$pdf->Ln();

$pdf->SetFont('Arial','',12);

$no = 1;

$query = mysqli_query($conn,"
SELECT *
FROM users
WHERE role='member'
");

while($data = mysqli_fetch_assoc($query)){

    $pdf->Cell(10,10,$no++,1);

    $pdf->Cell(70,10,$data['nama'],1);

    $pdf->Cell(70,10,$data['email'],1);

    $pdf->Cell(40,10,$data['role'],1);

    $pdf->Ln();

}

$pdf->Output();

?>