<?php
require('../fpdf/fpdf.php');
include '../config/koneksi.php';
include '../config/functions.php';

cekAdmin('../login.php');

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(190, 10, 'Laporan Buku Favorit Member', 0, 1, 'C');
$pdf->Ln(8);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(12, 9, 'No', 1);
$pdf->Cell(60, 9, 'Member', 1);
$pdf->Cell(90, 9, 'Buku Favorit', 1);
$pdf->Cell(28, 9, 'Status', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 10);
$rows = dbFetchAll(
    $conn,
    "SELECT us.nama, b.judul
     FROM favorit f
     JOIN users us ON f.id_user = us.id_user
     JOIN buku b ON f.id_buku = b.id_buku
     ORDER BY f.id_favorit DESC"
);
foreach ($rows as $idx => $data) {
    $pdf->Cell(12, 8, $idx + 1, 1);
    $pdf->Cell(60, 8, substr($data['nama'], 0, 28), 1);
    $pdf->Cell(90, 8, substr($data['judul'], 0, 42), 1);
    $pdf->Cell(28, 8, 'Favorit', 1);
    $pdf->Ln();
}

$pdf->Output();
