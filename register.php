<?php
session_start();

// Jika sudah login, langsung ke home
if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit;
}

require_once 'config/koneksi.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama']      ?? '');
    $email     = trim($_POST['email']     ?? '');
    $nohp      = trim($_POST['nohp']      ?? '');
    $password  = $_POST['password']       ?? '';
    $password2 = $_POST['password2']      ?? '';

    // Validasi
    if (empty($nama) || empty($email) || empty($nohp) || empty($password) || empty($password2)) {
        $error = 'Semua field harus diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (!preg_match('/^[0-9]{10,14}$/', $nohp)) {
        $error = 'Nomor HP tidak valid (10-14 digit angka).';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($password !== $password2) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        // Cek email sudah terdaftar
        $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($cek, 's', $email);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $error = 'Email sudah terdaftar. Silakan gunakan email lain.';
        } else {
            // Simpan user baru
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $ins  = mysqli_prepare($conn, "INSERT INTO users (nama, email, nohp, password) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($ins, 'ssss', $nama, $email, $nohp, $hash);

            if (mysqli_stmt_execute($ins)) {
                $success = 'Akun berhasil dibuat! Silakan login.';
            } else {
                $error = 'Terjadi kesalahan. Coba lagi.';
            }
            mysqli_stmt_close($ins);
        }
        mysqli_stmt_close($cek);
    }
}
?>
<!DOCTYPE html>
<html lang="en" style="height: 100%;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="icon" href="public/logo-barberbot.png">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/css/bootstrap.css">
</head>
<body>
    <main class="custom-container">
        <div class="section-prim cust-color-prim">
            <h1>BarberBot</h1>
            <h2>Welcome to BarberBot!</h2>

            <?php if ($error) : ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success) : ?>
                <div class="alert-success">
                    <?= htmlspecialchars($success) ?>
                    <a href="index.php">Login sekarang</a>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input
                        type="text"
                        name="nama"
                        id="nama"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                        required
                        autocomplete="name"
                    >
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        required
                        autocomplete="email"
                    >
                </div>
                <div class="mb-3">
                    <label for="nohp" class="form-label">Nomor HP / WhatsApp</label>
                    <input
                        type="tel"
                        name="nohp"
                        id="nohp"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['nohp'] ?? '') ?>"
                        placeholder="Contoh: 08123456789"
                        required
                    >
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        required
                        autocomplete="new-password"
                    >
                </div>
                <div class="mb-3">
                    <label for="password2" class="form-label">Konfirmasi Password</label>
                    <input
                        type="password"
                        name="password2"
                        id="password2"
                        class="form-control"
                        placeholder="Ulangi password"
                        required
                        autocomplete="new-password"
                    >
                </div>
                <button type="submit" class="btn btn-primary w-100">Daftar</button>
                <p class="mt-3">Sudah punya akun? <a href="index.php">Login di sini</a></p>
            </form>
        </div>

        <div class="section-sec cust-color-sec">
            <img class="logo-login" src="public/icon-barberbot.png" alt="BarberBot Logo">
            <p>Masuk ke BarberBot dan reservasi barbershop favoritmu dalam hitungan detik.
               Pilih barber terbaik, atur jadwal tanpa antre, dan nikmati pengalaman grooming
               yang lebih praktis, cepat, dan profesional.</p>
        </div>
    </main>
    <script src="assets/js/bootstrap.js"></script>
</body>
</html>