<?php
require('../fpdf/fpdf.php');
include '../config/koneksi.php';
include '../config/functions.php';

cekAdmin('../login.php');

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(190, 10, 'Laporan Data Member', 0, 1, 'C');
$pdf->Ln(8);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(12, 9, 'No', 1);
$pdf->Cell(68, 9, 'Nama', 1);
$pdf->Cell(75, 9, 'Email', 1);
$pdf->Cell(35, 9, 'Role', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 10);
$rows = dbFetchAll($conn, "SELECT nama, email, role FROM users WHERE role = 'member' ORDER BY id_user DESC");
foreach ($rows as $idx => $data) {
    $pdf->Cell(12, 8, $idx + 1, 1);
    $pdf->Cell(68, 8, substr($data['nama'], 0, 32), 1);
    $pdf->Cell(75, 8, substr($data['email'], 0, 36), 1);
    $pdf->Cell(35, 8, $data['role'], 1);
    $pdf->Ln();
}

$pdf->Output();
