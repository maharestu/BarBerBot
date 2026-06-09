<?php
session_start();

// Jika sudah login, langsung ke home
if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit;
}

require_once 'config/koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email dan password harus diisi.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, nama, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            header('Location: home.php');
            exit;
        } else {
            $error = 'Email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" style="height: 100%;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="icon" href="public/logo-barberbot.png">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/css/bootstrap.css">
</head>
<body>
    <main class="custom-container">
        <div class="section-prim cust-color-prim">
            <h1>BarberBot</h1>
            <h2>Welcome Back!</h2>

            <?php if ($error) : ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php">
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
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        required
                        autocomplete="current-password"
                    >
                </div>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
                <p class="mt-3">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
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