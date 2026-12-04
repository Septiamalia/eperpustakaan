<?php
require('../fpdf/fpdf.php');
include '../config/koneksi.php';
include '../config/functions.php';

cekAdmin('../login.php');

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(190, 10, 'Laporan Data Ulasan', 0, 1, 'C');
$pdf->Ln(8);

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(10, 9, 'No', 1);
$pdf->Cell(42, 9, 'Member', 1);
$pdf->Cell(63, 9, 'Buku', 1);
$pdf->Cell(18, 9, 'Rate', 1);
$pdf->Cell(57, 9, 'Komentar', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 9);
$rows = dbFetchAll(
    $conn,
    "SELECT us.nama, b.judul, u.rating, u.komentar
     FROM ulasan u
     JOIN users us ON u.id_user = us.id_user
     JOIN buku b ON u.id_buku = b.id_buku
     ORDER BY u.id_ulasan DESC"
);
foreach ($rows as $idx => $data) {
    $pdf->Cell(10, 8, $idx + 1, 1);
    $pdf->Cell(42, 8, substr($data['nama'], 0, 20), 1);
    $pdf->Cell(63, 8, substr($data['judul'], 0, 30), 1);
    $pdf->Cell(18, 8, $data['rating'] . '/5', 1);
    $pdf->Cell(57, 8, substr($data['komentar'], 0, 28), 1);
    $pdf->Ln();
}

$pdf->Output();
