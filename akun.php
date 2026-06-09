<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once 'method/crud-akun.php';

$user_id = $_SESSION['user_id'];
$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'edit_profil') {
        $nama  = trim($_POST['nama']  ?? '');
        $email = trim($_POST['email'] ?? '');
        $nohp  = trim($_POST['nohp']  ?? '');

        if (empty($nama) || empty($email) || empty($nohp)) {
            $error = 'Semua field harus diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid.';
        } elseif (!preg_match('/^[0-9]{10,14}$/', $nohp)) {
            $error = 'Nomor HP tidak valid (10-14 digit).';
        } else {
            $result = updateProfil($user_id, $nama, $email, $nohp);
            if ($result === 'email_duplikat') {
                $error = 'Email sudah digunakan akun lain.';
            } elseif ($result === true) {
                $_SESSION['nama'] = $nama;
                $success = 'Profil berhasil diperbarui.';
            } else {
                $error = 'Gagal memperbarui profil.';
            }
        }

    } elseif ($aksi === 'ganti_password') {
        $passwordLama       = $_POST['passwordLama']       ?? '';
        $passwordBaru       = $_POST['passwordBaru']       ?? '';
        $passwordKonfirmasi = $_POST['passwordKonfirmasi'] ?? '';

        if (empty($passwordLama) || empty($passwordBaru) || empty($passwordKonfirmasi)) {
            $error = 'Semua field harus diisi.';
        } elseif (strlen($passwordBaru) < 8) {
            $error = 'Password baru minimal 8 karakter.';
        } elseif ($passwordBaru !== $passwordKonfirmasi) {
            $error = 'Konfirmasi password tidak cocok.';
        } else {
            $result = updatePassword($user_id, $passwordLama, $passwordBaru);
            if ($result === 'password_lama_salah') {
                $error = 'Password lama tidak sesuai.';
            } elseif ($result === true) {
                $success = 'Password berhasil diubah.';
            } else {
                $error = 'Gagal mengubah password.';
            }
        }

    } elseif ($aksi === 'hapus_akun') {
        $passwordKonfirm = $_POST['passwordKonfirm'] ?? '';

        if (empty($passwordKonfirm)) {
            $error = 'Masukkan password untuk konfirmasi.';
        } else {
            $result = deleteAkun($user_id, $passwordKonfirm);
            if ($result === 'password_salah') {
                $error = 'Password salah. Akun tidak dihapus.';
            } elseif ($result === true) {
                // Hapus session lalu redirect ke login
                session_unset();
                session_destroy();
                header('Location: index.php?deleted=1');
                exit;
            } else {
                $error = 'Gagal menghapus akun. Coba lagi.';
            }
        }
    }
}

$user = getUserById($user_id);
if (!$user) {
    header('Location: logout.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun</title>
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
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="reservasi.php">Reservasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="antrian.php">Antrian</a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link fw-semibold active" aria-current="page" href="akun.php">Akun</a>
                    </li>
                </ul>
                <a href="logout.php" class="btn btn-danger ms-2">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <div class="page-hero hero-red">
        <h1>Profil <span>Saya</span></h1>
        <p>Kelola informasi akunmu di sini</p>
    </div>

    <div class="page-wrapper akun-wrapper">

        <?php if ($error) : ?>
            <div class="alert-error mb-3"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success) : ?>
            <div class="alert-success mb-3"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <!-- Profile Card -->
        <div class="akun-profile-card">
            <div class="akun-avatar">
                <span><?= strtoupper(substr($user['nama'], 0, 1)) ?></span>
            </div>
            <div class="akun-profile-info">
                <h4 class="cust-color-prim"><?= htmlspecialchars($user['nama']) ?></h4>
                <span class="cust-color-sec"><?= htmlspecialchars($user['email']) ?></span>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="akun-info-section">

            <div class="akun-info-card">
                <div class="akun-info-header">
                    <span class="akun-section-label">Informasi Akun</span>
                    <button class="btn-edit-akun" id="btnEditProfil">&#9998; Edit Profil</button>
                </div>
                <div class="akun-info-body">
                    <div class="akun-field">
                        <span class="akun-field-label">Nama Lengkap</span>
                        <span class="akun-field-value cust-color-prim"><?= htmlspecialchars($user['nama']) ?></span>
                    </div>
                    <div class="akun-field">
                        <span class="akun-field-label">Email</span>
                        <span class="akun-field-value cust-color-prim"><?= htmlspecialchars($user['email']) ?></span>
                    </div>
                    <div class="akun-field">
                        <span class="akun-field-label">Nomor HP / WhatsApp</span>
                        <span class="akun-field-value cust-color-prim"><?= htmlspecialchars($user['nohp']) ?></span>
                    </div>
                </div>
            </div>

            <div class="akun-info-card">
                <div class="akun-info-header">
                    <span class="akun-section-label">Keamanan</span>
                    <button class="btn-edit-akun" id="btnEditPassword">&#128274; Ganti Password</button>
                </div>
                <div class="akun-info-body">
                    <div class="akun-field">
                        <span class="akun-field-label">Password</span>
                        <span class="akun-field-value cust-color-prim">&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Zona Bahaya -->
        <div class="danger-zone">
            <div class="danger-zone-header">
                <span class="akun-section-label" style="color:#E11D2E;">Zona Bahaya</span>
            </div>
            <div class="danger-zone-body">
                <div class="danger-zone-info">
                    <p class="cust-color-prim">Hapus Akun</p>
                    <p class="cust-color-sec">Semua data termasuk riwayat reservasi akan dihapus permanen dan tidak bisa dipulihkan.</p>
                </div>
                <button class="btn-hapus-akun" id="btnHapusAkun">Hapus Akun</button>
            </div>
        </div>

        <div class="akun-logout-area">
            <a href="logout.php" class="btn-logout-full">Logout dari Akun</a>
        </div>

    </div>

    <!-- Modal Edit Profil -->
    <div class="modal-overlay" id="modalEditProfil">
        <div class="modal-box">
            <div class="modal-icon icon-info">&#9998;</div>
            <h4>Edit Profil</h4>
            <form method="POST" action="akun.php">
                <input type="hidden" name="aksi" value="edit_profil">
                <div class="edit-form" style="text-align:left;">
                    <div class="form-section">
                        <label class="form-label-cust" for="editNama">Nama Lengkap</label>
                        <input type="text" id="editNama" name="nama" class="form-control-cust"
                            value="<?= htmlspecialchars($user['nama']) ?>" required>
                    </div>
                    <div class="form-section">
                        <label class="form-label-cust" for="editEmail">Email</label>
                        <input type="email" id="editEmail" name="email" class="form-control-cust"
                            value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <div class="form-section" style="margin-bottom:0;">
                        <label class="form-label-cust" for="editNohp">Nomor HP / WhatsApp</label>
                        <input type="tel" id="editNohp" name="nohp" class="form-control-cust"
                            value="<?= htmlspecialchars($user['nohp']) ?>"
                            pattern="[0-9]{10,14}" required>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-ghost-cust" id="btnTutupEditProfil">Batal</button>
                    <button type="submit" class="btn-primary-cust">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Ganti Password -->
    <div class="modal-overlay" id="modalEditPassword">
        <div class="modal-box">
            <div class="modal-icon icon-warn">&#128274;</div>
            <h4>Ganti Password</h4>
            <form method="POST" action="akun.php">
                <input type="hidden" name="aksi" value="ganti_password">
                <div class="edit-form" style="text-align:left;">
                    <div class="form-section">
                        <label class="form-label-cust" for="passwordLama">Password Lama</label>
                        <div class="input-password-wrapper">
                            <input type="password" id="passwordLama" name="passwordLama" class="form-control-cust" placeholder="Masukkan password lama" required>
                            <button type="button" class="btn-toggle-pass" data-target="passwordLama">&#128065;</button>
                        </div>
                    </div>
                    <div class="form-section">
                        <label class="form-label-cust" for="passwordBaru">Password Baru</label>
                        <div class="input-password-wrapper">
                            <input type="password" id="passwordBaru" name="passwordBaru" class="form-control-cust" placeholder="Minimal 8 karakter" required>
                            <button type="button" class="btn-toggle-pass" data-target="passwordBaru">&#128065;</button>
                        </div>
                    </div>
                    <div class="form-section" style="margin-bottom:0;">
                        <label class="form-label-cust" for="passwordKonfirmasi">Konfirmasi Password Baru</label>
                        <div class="input-password-wrapper">
                            <input type="password" id="passwordKonfirmasi" name="passwordKonfirmasi" class="form-control-cust" placeholder="Ulangi password baru" required>
                            <button type="button" class="btn-toggle-pass" data-target="passwordKonfirmasi">&#128065;</button>
                        </div>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-ghost-cust" id="btnTutupEditPassword">Batal</button>
                    <button type="submit" class="btn-primary-cust">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Hapus Akun -->
    <div class="modal-overlay" id="modalHapusAkun">
        <div class="modal-box">
            <div class="modal-icon icon-warn">&#9888;</div>
            <h4>Hapus Akun?</h4>
            <p>Semua data dan riwayat reservasimu akan <strong style="color:#E11D2E;">dihapus permanen</strong> dan tidak bisa dipulihkan. Masukkan password untuk melanjutkan.</p>
            <form method="POST" action="akun.php">
                <input type="hidden" name="aksi" value="hapus_akun">
                <div class="edit-form" style="text-align:left;">
                    <div class="form-section" style="margin-bottom:0;">
                        <label class="form-label-cust" for="passwordKonfirm">Password</label>
                        <div class="input-password-wrapper">
                            <input type="password" id="passwordKonfirm" name="passwordKonfirm" class="form-control-cust" placeholder="Masukkan passwordmu" required>
                            <button type="button" class="btn-toggle-pass" data-target="passwordKonfirm">&#128065;</button>
                        </div>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-ghost-cust" id="btnTutupHapusAkun">Batal</button>
                    <button type="submit" class="btn-danger-cust">Ya, Hapus Akunku</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Auto buka modal jika ada error setelah POST -->
    <?php if ($error && isset($_POST['aksi'])) : ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var aksi = '<?= htmlspecialchars($_POST['aksi']) ?>';
            if (aksi === 'edit_profil')    bukaModal('modalEditProfil');
            if (aksi === 'ganti_password') bukaModal('modalEditPassword');
            if (aksi === 'hapus_akun')     bukaModal('modalHapusAkun');
        });
    </script>
    <?php endif; ?>

    <div class="toast-notif" id="toastNotif"></div>

    <div class="footer-bottom cust-color-prim">
        &copy; 2026 BarberBot. All Rights Reserved.
    </div>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/script.js"></script>
</body>
</html>