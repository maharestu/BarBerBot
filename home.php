<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once 'method/cabang.php';
require_once 'method/paket.php';

$cabang = getAllCabang();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - BarberBot</title>
    <link rel="icon" href="public/logo-barberbot.png">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/css/bootstrap.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid px-md-5">
            <a class="navbar-brand" href="home.php"><img src="public/icon-barberbot.png" alt="icon-barberbot" width="120" height="40"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item active">
                        <a class="nav-link fw-semibold active" aria-current="page" href="home.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="reservasi.php">Reservasi</a>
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

    <!-- Image Slider -->
    <div id="carouselExampleIndicators" class="carousel slide">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <a href="reservasi.php">
                    <img src="public/promo-banner-2.png" class="d-block w-100" height="480px" alt="banner-promo-2">
                </a>
            </div>
            <div class="carousel-item">
                <a href="reservasi.php">
                    <img src="public/promo-banner-3.png" class="d-block w-100" height="480px" alt="banner-promo-3">
                </a>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Pricelist -->
    <div class="cust-color-prim text-center mt-4 mb-4">
        <h2>Belum gajian, rambut udah panjang?</h2>
        <h4>Tak apa Sobat, kami punya penawaran menarik buatmu</h4>
    </div>
     <div class="container pricelist">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card cust-bg-card text-center h-100 cust-color-prim">
                    <div class="card-body">
                        <h4 class="cust-color-blue">Ganteng Basic</h4>
                        <h3><span class="price cust-color-red">Rp29.000</span></h3>
                        <p>
                          Konsultasi model rambut singkat <br>
                          Haircut <br>
                          Hair styling (pomade/wax)
                        </p>
                    </div>
                    <div class="card-footer d-flex justify-content-center">
                        <a href="reservasi.php" class=" btn btn-primary">Reservasi Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card cust-bg-card text-center h-100 cust-color-prim">
                    <div class="card-body">
                        <h4 class="cust-color-blue">Ganteng Stage 2</h4>
                        <h3><span class="price cust-color-red">Rp45.000</span></h3>
                        <p>
                          Konsultasi model rambut <br>
                          Haircut <br>
                          Hair styling <br>
                          Hair wash <br>
                          Shaving (opsional) <br>
                          Pijat singkat
                        </p>
                    </div>
                    <div class="card-footer d-flex justify-content-center">
                        <a href="reservasi.php" class=" btn btn-primary">Reservasi Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card cust-bg-card text-center h-100 cust-color-prim">
                    <div class="card-body">
                        <h4 class="cust-color-blue">Ganteng Final Form</h4>
                        <h3><span class="price cust-color-red">Rp55.000</span></h3>
                        <p>
                          Konsultasi model rambut <br>
                          Haircut <br>
                          Hair styling <br>
                          Hair wash <br>
                          Facial hot towel <br>
                          Shaving (opsional) <br>
                          Pijat <br>
                          Parfum finishing 
                        </p>
                    </div>
                    <div class="card-footer d-flex justify-content-center">
                        <a href="reservasi.php" class=" btn btn-primary">Reservasi Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Cabang -->
    <div class="cust-color-prim text-center mt-4 mb-4">
        <h2>Bingung mau cukur di mana?</h2>
        <h4>Tenang, kami selalu ada di dekatmu</h4>
    </div>
    <div class="container-fluid mt-4 px-4 mb-4">
        <div class="row g-4 mx-0">
            <?php foreach ($cabang as $item) : ?>
            <div class="col-md-3">
                <div class="card cust-bg-card h-100" style="width: 18rem;">
                    <img src="public/<?= htmlspecialchars($item['img']) ?>" class="card-img-top" alt="front-store">
                    <div class="card-body">
                        <h5 class="card-title cust-color-red"><?= htmlspecialchars($item['nama']) ?></h5>
                        <h6 class="card-subtitle mb-2 cust-color-blue"><?= htmlspecialchars($item['operasional']) ?></h6>
                        <p class="card-text my-card-scroll cust-color-prim"><?= htmlspecialchars($item['lokasi']) ?></p>
                    </div>
                    <div class="card-footer d-flex justify-content-center">
                        <a href="reservasi.php" class="btn btn-primary">Reservasi Sekarang</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="footer-bottom cust-color-prim">
        &copy; 2026 BarberBot. All Rights Reserved.
    </div>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/script.js"></script>
</body>
</html>