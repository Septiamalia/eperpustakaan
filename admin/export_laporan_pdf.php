<?php
require_once '../fpdf/fpdf.php';
include_once '../config/koneksi.php';
include_once '../config/functions.php';
include_once 'includes/laporan_helper.php';

cekAdmin('../login.php');

$jenis = $_GET['jenis'] ?? 'peminjaman';
$allowedJenis = ['peminjaman', 'denda', 'populer', 'rating', 'member'];
if (!in_array($jenis, $allowedJenis, true)) {
    $jenis = 'peminjaman';
}

$dari = $_GET['dari'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari)) {
    $dari = date('Y-m-01');
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) {
    $sampai = date('Y-m-d');
}

$laporan = getLaporanData($conn, $jenis, $dari, $sampai);

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 15);
$pdf->Cell(277, 9, $laporan['title'], 0, 1, 'C');

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(277, 6, 'Periode: ' . $dari . ' s/d ' . $sampai, 0, 1, 'C');
$pdf->Ln(4);

foreach ($laporan['summary'] as $label => $val) {
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(55, 6, $label . ': ' . $val, 0, 0);
}
$pdf->Ln(10);

$widths = [12, 65, 85, 35, 40, 40];
if (count($laporan['columns']) === 7) {
    $widths = [12, 65, 50, 45, 35, 35, 35];
}

$pdf->SetFont('Arial', 'B', 9);
foreach ($laporan['columns'] as $i => $col) {
    $w = $widths[$i] ?? 35;
    $pdf->Cell($w, 8, $col, 1, 0, 'C');
}
$pdf->Ln();

$pdf->SetFont('Arial', '', 9);
foreach ($laporan['rows'] as $idx => $r) {
    $cells = [];
    if ($jenis === 'peminjaman') {
        $cells = [$idx + 1, substr($r['nama_member'], 0, 30), substr($r['judul'], 0, 42), $r['tanggal_pinjam'], $r['tanggal_kembali'], ucfirst($r['status'])];
    } elseif ($jenis === 'denda') {
        $cells = [$idx + 1, substr($r['nama_member'], 0, 30), substr($r['judul'], 0, 42), $r['tanggal_kembali'], 'Rp ' . number_format((int) $r['denda'], 0, ',', '.'), ucfirst($r['status_denda'])];
    } elseif ($jenis === 'populer') {
        $cells = [$idx + 1, substr($r['judul'], 0, 32), $r['tipe'] === 'ebook' ? 'E-Book' : 'Fisik', substr($r['nama_kategori'], 0, 20), (int) $r['total_pinjam'], (int) $r['total_favorit'], (int) $r['skor_populer']];
    } elseif ($jenis === 'rating') {
        $cells = [$idx + 1, substr($r['judul'], 0, 35), $r['tipe'] === 'ebook' ? 'E-Book' : 'Fisik', substr($r['nama_kategori'], 0, 22), $r['rata_rating'], (int) $r['total_ulasan']];
    } elseif ($jenis === 'member') {
        $cells = [$idx + 1, substr($r['nama'], 0, 30), substr($r['email'], 0, 26), (int) $r['total_pinjam'], (int) $r['total_ulasan'], (int) $r['total_baca'], (int) $r['total_aktivitas']];
    }

    foreach ($cells as $i => $val) {
        $w = $widths[$i] ?? 35;
        $pdf->Cell($w, 7, (string) $val, 1);
    }
    $pdf->Ln();
}

$pdf->Output('I', 'laporan_' . $jenis . '.pdf');
