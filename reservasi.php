<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once 'method/cabang.php';
require_once 'method/paket.php';
require_once 'method/crud-reservasi.php';

$user_id = $_SESSION['user_id'];
$error   = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cabang_id = (int)($_POST['cabang']  ?? 0);
    $paket_id  = (int)($_POST['paket_id'] ?? 0);
    $tanggal   = $_POST['tanggal'] ?? '';
    $nama      = trim($_POST['nama']  ?? '');
    $nohp      = trim($_POST['nohp']  ?? '');

    if (!$cabang_id || !$paket_id || empty($tanggal) || empty($nama) || empty($nohp)) {
        $error = 'Semua field harus diisi.';
    } elseif (strtotime($tanggal) < strtotime('today')) {
        $error = 'Tanggal tidak boleh di masa lalu.';
    } elseif (createReservasi($user_id, $cabang_id, $paket_id, $tanggal)) {
        $success = true;
    } else {
        $error = 'Gagal membuat reservasi. Coba lagi.';
    }
}

$semuaCabang = getAllCabang();
$semuaPaket  = getAllPaket();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi</title>
    <link rel="icon" href="public/logo-barberbot.png">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/css/bootstrap.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid px-md-5">
            <a class="navbar-brand" href="home.php">
                <img src="public/icon-barberbot.png" alt="icon-barberbot" width="120" height="40">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="home.php">Home</a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link fw-semibold active" aria-current="page" href="reservasi.php">Reservasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="antrian.php">Antrian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="akun.php">Akun</a>
                    </li>
                </ul>
                <a href="logout.php" class="btn btn-danger ms-2">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <div class="page-hero hero-red">
        <h1>Buat <span>Reservasi</span> Sekarang</h1>
        <p>Isi form di bawah dan kami siapkan semuanya buat kamu</p>
    </div>

    <!-- Form -->
    <div class="page-wrapper form-wrapper">
        <div class="form-card">
            <div class="form-card-header">
                <span class="step-badge">FORM RESERVASI</span>
                <h5>Lengkapi data di bawah ini</h5>
            </div>
            <div class="form-card-body">

                <?php if ($error) : ?>
                    <div class="alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form id="reservasiForm" method="POST" action="reservasi.php">

                    <!-- Nama Lengkap -->
                    <div class="form-section">
                        <label class="form-label-cust" for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" class="form-control-cust"
                            placeholder="Masukkan nama lengkap kamu"
                            value="<?= htmlspecialchars($_POST['nama'] ?? $_SESSION['nama'] ?? '') ?>"
                            required>
                    </div>

                    <!-- Nomor HP -->
                    <div class="form-section">
                        <label class="form-label-cust" for="nohp">Nomor HP / WhatsApp</label>
                        <input type="tel" id="nohp" name="nohp" class="form-control-cust"
                            placeholder="Contoh: 08123456789"
                            value="<?= htmlspecialchars($_POST['nohp'] ?? '') ?>"
                            pattern="[0-9]{10,14}" required>
                    </div>

                    <hr class="form-divider">

                    <!-- Pilih Cabang -->
                    <div class="form-section">
                        <label class="form-label-cust" for="cabang">Pilih Cabang</label>
                        <div class="select-wrapper">
                            <select id="cabang" name="cabang" class="form-select-cust" required>
                                <option value="" disabled selected>-- Pilih cabang terdekat --</option>
                                <?php foreach ($semuaCabang as $c) : ?>
                                    <option value="<?= $c['id'] ?>"
                                        <?= (($_POST['cabang'] ?? '') == $c['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($c['nama']) ?> &mdash; <?= htmlspecialchars($c['operasional']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Tanggal -->
                    <div class="form-section">
                        <label class="form-label-cust" for="tanggal">Tanggal Kunjungan</label>
                        <input type="date" id="tanggal" name="tanggal" class="form-control-cust"
                            value="<?= htmlspecialchars($_POST['tanggal'] ?? '') ?>"
                            required>
                    </div>

                    <hr class="form-divider">

                    <!-- Pilih Paket -->
                    <div class="form-section">
                        <label class="form-label-cust">Pilih Paket Layanan</label>
                        <div class="paket-grid">
                            <?php foreach ($semuaPaket as $p) : ?>
                            <div class="paket-option">
                                <input type="radio" name="paket_id" id="paket-<?= $p['id'] ?>"
                                    value="<?= $p['id'] ?>"
                                    <?= (($_POST['paket_id'] ?? '') == $p['id']) ? 'checked' : '' ?>
                                    required>
                                <label for="paket-<?= $p['id'] ?>">
                                    <div class="paket-check">&#10003;</div>
                                    <div class="paket-name"><?= htmlspecialchars($p['nama']) ?></div>
                                    <div class="paket-price">Rp<?= number_format($p['harga'], 0, ',', '.') ?></div>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <hr class="form-divider">

                    <button type="submit" class="btn-reservasi">
                        Konfirmasi Reservasi &rarr;
                    </button>

                </form>
            </div>
        </div>
    </div>

    <!-- Modal Sukses -->
    <div class="modal-overlay <?= $success ? 'show' : '' ?>" id="successModal">
        <div class="modal-box">
            <div class="modal-icon icon-check">&#10003;</div>
            <h4>Reservasi Berhasil!</h4>
            <p>Reservasimu telah kami terima. Nomor antrian kamu akan tampil di halaman Antrian.</p>
            <div class="modal-actions">
                <a href="antrian.php" class="btn-primary-cust">Lihat Antrian</a>
                <a href="reservasi.php" class="btn-ghost-cust">Buat Lagi</a>
            </div>
        </div>
    </div>

    <div class="toast-notif" id="toastNotif"></div>

    <div class="footer-bottom cust-color-prim">
        &copy; 2026 BarberBot. All Rights Reserved.
    </div>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/script.js"></script>
</body>
</html>