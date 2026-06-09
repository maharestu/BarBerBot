<?php
/* ================================================
    Fungsi database untuk tabel paket
   ================================================ */

require_once __DIR__ . '/../config/koneksi.php';

//    READ: ambil semua paket
function getAllPaket() {
    global $conn;
    $result = mysqli_query($conn, "SELECT * FROM paket ORDER BY harga ASC");
    if (!$result) return [];

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}


//    READ: ambil satu paket by ID
function getPaketById($id) {
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT * FROM paket WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data   = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $data ?: null;
}

//    READ: ambil satu paket by kode
function getPaketByKode($kode) {
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT * FROM paket WHERE kode = ?");
    mysqli_stmt_bind_param($stmt, 's', $kode);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data   = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $data ?: null;
}


//    Format harga dari integer ke Rupiah
function formatHarga($angka) {
    return 'Rp' . number_format($angka, 0, ',', '.');
}