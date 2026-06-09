<?php
/* ================================================
   Fungsi database untuk tabel reservasi
   ================================================ */

require_once __DIR__ . '/../config/koneksi.php';


//    READ: ambil semua reservasi milik satu user
function getReservasiByUser($user_id) {
    global $conn;
    $stmt = mysqli_prepare($conn, "
        SELECT
            r.id,
            r.nomor_antrian,
            r.tanggal,
            r.status,
            r.created_at,
            c.nama    AS cabang,
            c.id      AS cabang_id,
            p.id      AS paket_id,
            p.nama    AS paket,
            p.kode    AS paket_kode,
            p.harga   AS harga
        FROM reservasi r
        JOIN cabang c ON r.cabang_id = c.id
        JOIN paket  p ON r.paket_id  = p.id
        WHERE r.user_id = ?
        ORDER BY r.tanggal DESC, r.id DESC
    ");
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $data;
}

//    READ: ambil satu reservasi by ID (+ validasi milik user)
function getReservasiById($id, $user_id) {
    global $conn;
    $stmt = mysqli_prepare($conn, "
        SELECT
            r.*,
            c.nama  AS cabang,
            p.nama  AS paket,
            p.kode  AS paket_kode,
            p.harga AS harga
        FROM reservasi r
        JOIN cabang c ON r.cabang_id = c.id
        JOIN paket  p ON r.paket_id  = p.id
        WHERE r.id = ? AND r.user_id = ?
    ");
    mysqli_stmt_bind_param($stmt, 'ii', $id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data   = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $data ?: null;
}

//    CREATE: tambah reservasi baru
function createReservasi($user_id, $cabang_id, $paket_id, $tanggal) {
    global $conn;
    $stmt = mysqli_prepare($conn, "
        INSERT INTO reservasi (user_id, cabang_id, paket_id, tanggal)
        VALUES (?, ?, ?, ?)
    ");
    mysqli_stmt_bind_param($stmt, 'iiis', $user_id, $cabang_id, $paket_id, $tanggal);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

//    UPDATE: ubah cabang, paket, dan tanggal reservasi
//    Hanya boleh jika status masih 'menunggu'
function updateReservasi($id, $user_id, $cabang_id, $paket_id, $tanggal) {
    global $conn;
    $stmt = mysqli_prepare($conn, "
        UPDATE reservasi
        SET cabang_id = ?, paket_id = ?, tanggal = ?
        WHERE id = ? AND user_id = ? AND status = 'menunggu'
    ");
    mysqli_stmt_bind_param($stmt, 'iisii', $cabang_id, $paket_id, $tanggal, $id, $user_id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

//    UPDATE: batalkan reservasi
//    Hanya boleh jika status masih 'menunggu'
function batalkanReservasi($id, $user_id) {
    global $conn;
    $stmt = mysqli_prepare($conn, "
        UPDATE reservasi
        SET status = 'dibatalkan'
        WHERE id = ? AND user_id = ? AND status = 'menunggu'
    ");
    mysqli_stmt_bind_param($stmt, 'ii', $id, $user_id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}