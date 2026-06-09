<?php
/* ================================================
   Fungsi database untuk tabel cabang
   ================================================ */

require_once __DIR__ . '/../config/koneksi.php';

// READ: ambil semua cabang
function getAllCabang() {
    global $conn;
    $result = mysqli_query($conn, "SELECT * FROM cabang ORDER BY id ASC");
    if (!$result) return [];

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}


//    READ: ambil satu cabang by ID
function getCabangById($id) {
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT * FROM cabang WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data   = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $data ?: null;
}