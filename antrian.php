<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once 'method/crud-reservasi.php';
require_once 'method/cabang.php';
require_once 'method/paket.php';

$user_id = $_SESSION['user_id'];
$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $id   = (int)($_POST['reservasi_id'] ?? 0);

    if ($aksi === 'batal') {
        if (batalkanReservasi($id, $user_id)) {
            $success = 'Reservasi berhasil dibatalkan.';
        } else {
            $error = 'Gagal membatalkan reservasi.';
        }

    } elseif ($aksi === 'ubah') {
        $cabang_id = (int)($_POST['cabang_id'] ?? 0);
        $paket_id  = (int)($_POST['paket_id']  ?? 0);
        $tanggal   = $_POST['tanggal'] ?? '';

        if (!$cabang_id || !$paket_id || empty($tanggal)) {
            $error = 'Semua field harus diisi.';
        } elseif (strtotime($tanggal) < strtotime('today')) {
            $error = 'Tanggal tidak boleh di masa lalu.';
        } elseif (updateReservasi($id, $user_id, $cabang_id, $paket_id, $tanggal)) {
            $success = 'Reservasi berhasil diubah.';
        } else {
            $error = 'Gagal mengubah reservasi.';
        }
    }
}

$antrian     = getReservasiByUser($user_id);
$semuaCabang = getAllCabang();
$semuaPaket  = getAllPaket();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrian</title>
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
                    <li class="nav-item active">
                        <a class="nav-link fw-semibold active" aria-current="page" href="antrian.php">Antrian</a>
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
    <div class="page-hero hero-blue">
        <h1>Antrian <span>Saya</span></h1>
        <p>Pantau dan kelola reservasimu di sini</p>
    </div>

    <div class="page-wrapper antrian-wrapper">

        <?php if ($error) : ?>
            <div class="alert-error mb-3"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success) : ?>
            <div class="alert-success mb-3"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <!-- Filter Tab -->
        <div class="filter-tab-group">
            <button class="filter-tab active" data-filter="semua">Semua</button>
            <button class="filter-tab" data-filter="menunggu">Menunggu</button>
            <button class="filter-tab" data-filter="selesai">Selesai</button>
            <button class="filter-tab" data-filter="dibatalkan">Dibatalkan</button>
        </div>

        <!-- Daftar Antrian -->
        <div class="antrian-list" id="antrianList">
            <?php if (empty($antrian)) : ?>
                <div class="empty-state">
                    <div class="empty-icon">&#9973;</div>
                    <h5>Belum ada antrian</h5>
                    <p>Kamu belum pernah membuat reservasi</p>
                    <a href="reservasi.php" class="btn-reservasi-link">Buat Reservasi Sekarang</a>
                </div>
            <?php else : ?>
                <?php foreach ($antrian as $item) : ?>
                <div class="antrian-card" data-status="<?= $item['status'] ?>" data-id="<?= $item['id'] ?>">

                    <div class="antrian-card-header">
                        <div class="nomor-antrian">
                            <span class="nomor-label">Nomor Antrian</span>
                            <span class="nomor-value"><?= htmlspecialchars($item['nomor_antrian']) ?></span>
                        </div>
                        <span class="status-badge status-<?= $item['status'] ?>">
                            <?= ucfirst($item['status']) ?>
                        </span>
                    </div>

                    <div class="antrian-card-body">
                        <div class="info-row">
                            <div class="info-item">
                                <span class="info-label">Cabang</span>
                                <span class="info-value cust-color-prim"><?= htmlspecialchars($item['cabang']) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Paket</span>
                                <span class="info-value cust-color-blue"><?= htmlspecialchars($item['paket']) ?></span>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-item">
                                <span class="info-label">Tanggal</span>
                                <span class="info-value cust-color-prim">
                                    <?= date('d M Y', strtotime($item['tanggal'])) ?>
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Harga</span>
                                <span class="info-value cust-color-red">
                                    Rp<?= number_format($item['harga'], 0, ',', '.') ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <?php if ($item['status'] === 'menunggu') : ?>
                    <div class="antrian-card-footer">
                        <button class="btn-edit"
                            data-id="<?= $item['id'] ?>"
                            data-nomor="<?= htmlspecialchars($item['nomor_antrian']) ?>"
                            data-cabang-id="<?= $item['cabang_id'] ?>"
                            data-tanggal="<?= $item['tanggal'] ?>"
                            data-paket-id="<?= $item['paket_id'] ?>">
                            &#9998; Ubah Reservasi
                        </button>
                        <button class="btn-batal"
                            data-id="<?= $item['id'] ?>"
                            data-nomor="<?= htmlspecialchars($item['nomor_antrian']) ?>">
                            &#10005; Batalkan
                        </button>
                    </div>
                    <?php endif; ?>

                </div>
                <?php endforeach; ?>

                <div class="empty-state" id="emptyState" style="display:none;">
                    <div class="empty-icon">&#9973;</div>
                    <h5>Tidak ada antrian</h5>
                    <p>Belum ada reservasi dengan status ini</p>
                    <a href="reservasi.php" class="btn-reservasi-link">Buat Reservasi Sekarang</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal Batalkan -->
    <div class="modal-overlay" id="modalBatal">
        <div class="modal-box">
            <div class="modal-icon icon-warn">&#9888;</div>
            <h4>Batalkan Reservasi?</h4>
            <p>Reservasi <strong id="modalBatalNomor" class="cust-color-red"></strong> akan dibatalkan. Tindakan ini tidak bisa diurungkan.</p>
            <form method="POST" action="antrian.php">
                <input type="hidden" name="aksi" value="batal">
                <input type="hidden" name="reservasi_id" id="inputBatalId">
                <div class="modal-actions">
                    <button type="button" class="btn-ghost-cust" id="btnTutupBatal">Kembali</button>
                    <button type="submit" class="btn-danger-cust">Ya, Batalkan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Ubah Reservasi -->
    <div class="modal-overlay" id="modalEdit">
        <div class="modal-box modal-box-lg">
            <div class="modal-icon icon-info">&#9998;</div>
            <h4>Ubah Reservasi</h4>
            <p class="cust-color-sec">Nomor <strong id="modalEditNomor" class="cust-color-blue"></strong></p>
            <form method="POST" action="antrian.php">
                <input type="hidden" name="aksi" value="ubah">
                <input type="hidden" name="reservasi_id" id="inputEditId">
                <div class="edit-form">

                    <div class="form-section">
                        <label class="form-label-cust" for="editCabang">Cabang</label>
                        <div class="select-wrapper">
                            <select name="cabang_id" id="editCabang" class="form-select-cust" required>
                                <?php foreach ($semuaCabang as $c) : ?>
                                    <option value="<?= $c['id'] ?>" data-nama="<?= htmlspecialchars($c['nama']) ?>">
                                        <?= htmlspecialchars($c['nama']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-section">
                        <label class="form-label-cust" for="editTanggal">Tanggal Kunjungan</label>
                        <input type="date" name="tanggal" id="editTanggal" class="form-control-cust" required>
                    </div>

                    <div class="form-section">
                        <label class="form-label-cust">Paket Layanan</label>
                        <div class="paket-grid-mini">
                            <?php foreach ($semuaPaket as $p) : ?>
                            <div class="paket-option-mini">
                                <input type="radio" name="paket_id"
                                    id="editPaket-<?= $p['id'] ?>"
                                    value="<?= $p['id'] ?>">
                                <label for="editPaket-<?= $p['id'] ?>">
                                    <div class="paket-check-mini">&#10003;</div>
                                    <div class="paket-name"><?= htmlspecialchars($p['nama']) ?></div>
                                    <div class="paket-price">Rp<?= number_format($p['harga'], 0, ',', '.') ?></div>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-ghost-cust" id="btnTutupEdit">Batal</button>
                    <button type="submit" class="btn-primary-cust">Simpan Perubahan</button>
                </div>
            </form>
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