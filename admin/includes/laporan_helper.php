<?php

function getLaporanData(mysqli $conn, string $jenis, string $dari, string $sampai): array
{
    if ($jenis === 'denda') {
        $rows = dbFetchAll(
            $conn,
            "SELECT p.id_peminjaman, u.nama AS nama_member, b.judul, p.tanggal_pinjam, p.tanggal_kembali, p.tanggal_dikembalikan_real, p.denda, p.status_denda
             FROM peminjaman p
             JOIN users u ON p.id_user = u.id_user
             JOIN buku b ON p.id_buku = b.id_buku
             WHERE p.denda > 0 AND p.tanggal_pinjam BETWEEN ? AND ?
             ORDER BY p.id_peminjaman DESC",
            'ss',
            [$dari, $sampai]
        );
        $lunas = 0;
        $belum = 0;
        foreach ($rows as $r) {
            if ($r['status_denda'] === 'lunas') {
                $lunas += (int) $r['denda'];
            } else {
                $belum += (int) $r['denda'];
            }
        }
        return [
            'title' => 'Laporan Denda',
            'summary' => [
                'Total Kasus Denda' => count($rows),
                'Denda Terkumpul (Lunas)' => 'Rp ' . number_format($lunas, 0, ',', '.'),
                'Denda Belum Lunas' => 'Rp ' . number_format($belum, 0, ',', '.'),
            ],
            'columns' => ['No', 'Member', 'Judul Buku', 'Jatuh Tempo', 'Nominal', 'Status'],
            'rows' => $rows,
        ];
    }

    if ($jenis === 'populer') {
        $rows = dbFetchAll(
            $conn,
            "SELECT b.judul, b.tipe, COALESCE(k.nama_kategori, 'Umum') AS nama_kategori,
                    COUNT(DISTINCT p.id_peminjaman) AS total_pinjam,
                    COUNT(DISTINCT f.id_favorit) AS total_favorit,
                    (COUNT(DISTINCT p.id_peminjaman) + COUNT(DISTINCT f.id_favorit)) AS skor_populer
             FROM buku b
             LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
             LEFT JOIN peminjaman p ON b.id_buku = p.id_buku
             LEFT JOIN favorit f ON b.id_buku = f.id_buku
             GROUP BY b.id_buku
             ORDER BY skor_populer DESC, total_pinjam DESC, b.id_buku DESC
             LIMIT 20"
        );
        return [
            'title' => 'Laporan Buku Terpopuler',
            'summary' => [
                'Total Buku Ditampilkan' => count($rows),
            ],
            'columns' => ['No', 'Judul Buku', 'Tipe', 'Kategori', 'Dipinjam', 'Favorit', 'Skor'],
            'rows' => $rows,
        ];
    }

    if ($jenis === 'rating') {
        $rows = dbFetchAll(
            $conn,
            "SELECT b.judul, b.tipe, COALESCE(k.nama_kategori, 'Umum') AS nama_kategori,
                    ROUND(AVG(u.rating), 2) AS rata_rating,
                    COUNT(u.id_ulasan) AS total_ulasan
             FROM buku b
             LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
             JOIN ulasan u ON b.id_buku = u.id_buku
             GROUP BY b.id_buku
             ORDER BY rata_rating DESC, total_ulasan DESC
             LIMIT 20"
        );
        return [
            'title' => 'Laporan Buku Rating Tertinggi',
            'summary' => [
                'Total Buku Diulas' => count($rows),
            ],
            'columns' => ['No', 'Judul Buku', 'Tipe', 'Kategori', 'Rata Rating', 'Ulasan'],
            'rows' => $rows,
        ];
    }

    if ($jenis === 'member') {
        $rows = dbFetchAll(
            $conn,
            "SELECT u.nama, u.email,
                    COUNT(DISTINCT p.id_peminjaman) AS total_pinjam,
                    COUNT(DISTINCT ul.id_ulasan) AS total_ulasan,
                    COUNT(DISTINCT rb.id_riwayat) AS total_baca,
                    (COUNT(DISTINCT p.id_peminjaman) + COUNT(DISTINCT ul.id_ulasan) + COUNT(DISTINCT rb.id_riwayat)) AS total_aktivitas
             FROM users u
             LEFT JOIN peminjaman p ON u.id_user = p.id_user
             LEFT JOIN ulasan ul ON u.id_user = ul.id_user
             LEFT JOIN riwayat_baca rb ON u.id_user = rb.id_user
             WHERE u.role = 'member'
             GROUP BY u.id_user
             ORDER BY total_aktivitas DESC, total_pinjam DESC
             LIMIT 20"
        );
        return [
            'title' => 'Laporan Member Paling Aktif',
            'summary' => [
                'Total Member Ditampilkan' => count($rows),
            ],
            'columns' => ['No', 'Nama Member', 'Email', 'Pinjam', 'Ulasan', 'Baca E-Book', 'Total'],
            'rows' => $rows,
        ];
    }

    $rows = dbFetchAll(
        $conn,
        "SELECT p.id_peminjaman, u.nama AS nama_member, b.judul, p.tanggal_pinjam, p.tanggal_kembali, p.tanggal_dikembalikan_real, p.status
         FROM peminjaman p
         JOIN users u ON p.id_user = u.id_user
         JOIN buku b ON p.id_buku = b.id_buku
         WHERE p.tanggal_pinjam BETWEEN ? AND ?
         ORDER BY p.id_peminjaman DESC",
        'ss',
        [$dari, $sampai]
    );
    $aktif = 0;
    $kembali = 0;
    foreach ($rows as $r) {
        if ($r['status'] === 'dipinjam') {
            $aktif++;
        } else {
            $kembali++;
        }
    }
    return [
        'title' => 'Laporan Peminjaman Periode',
        'summary' => [
            'Total Peminjaman' => count($rows),
            'Masih Dipinjam' => $aktif,
            'Sudah Dikembalikan' => $kembali,
        ],
        'columns' => ['No', 'Member', 'Judul Buku', 'Tgl Pinjam', 'Jatuh Tempo', 'Status'],
        'rows' => $rows,
    ];
}
