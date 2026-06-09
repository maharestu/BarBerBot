<?php
/* ================================================
   Fungsi database untuk tabel users
   ================================================ */

require_once __DIR__ . '/../config/koneksi.php';


//    READ: ambil data user by ID
function getUserById($id) {
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT id, nama, email, nohp FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data   = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $data ?: null;
}


//    UPDATE: update nama, email, nohp
function updateProfil($id, $nama, $email, $nohp) {
    global $conn;

    // Cek email tidak dipakai user lain
    $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND id != ?");
    mysqli_stmt_bind_param($cek, 'si', $email, $id);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);
    if (mysqli_stmt_num_rows($cek) > 0) {
        mysqli_stmt_close($cek);
        return 'email_duplikat';
    }
    mysqli_stmt_close($cek);

    $stmt = mysqli_prepare($conn, "UPDATE users SET nama = ?, email = ?, nohp = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'sssi', $nama, $email, $nohp, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok ? true : false;
}


//    UPDATE: ganti password
function updatePassword($id, $passwordLama, $passwordBaru) {
    global $conn;

    // Ambil hash password saat ini
    $stmt = mysqli_prepare($conn, "SELECT password FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user   = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$user || !password_verify($passwordLama, $user['password'])) {
        return 'password_lama_salah';
    }

    $hash = password_hash($passwordBaru, PASSWORD_BCRYPT);
    $upd  = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
    mysqli_stmt_bind_param($upd, 'si', $hash, $id);
    $ok = mysqli_stmt_execute($upd);
    mysqli_stmt_close($upd);
    return $ok ? true : false;
}


//    DELETE: hapus akun user beserta seluruh reservasinya
//    Password diminta ulang sebagai konfirmasi
function deleteAkun($id, $password) {
    global $conn;
 
    // Verifikasi password sebelum hapus
    $stmt = mysqli_prepare($conn, "SELECT password FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user   = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
 
    if (!$user || !password_verify($password, $user['password'])) {
        return 'password_salah';
    }
 
    // Hapus user — reservasi ikut terhapus karena ON DELETE CASCADE di FK
    $del = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
    mysqli_stmt_bind_param($del, 'i', $id);
    $ok = mysqli_stmt_execute($del);
    mysqli_stmt_close($del);
    return $ok ? true : false;
}