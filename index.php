<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 2) {
    header("Location: login.php");
    exit;
}

$galeri = mysqli_query($conn, "SELECT * FROM galeri_latihan ORDER BY created_at DESC");
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TennisInKuy | Kursus Tenis Meja</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Teko:ital,wght@0,400;0,500;0,600;0,700;1,700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --brand-orange: #fe6b00;
            --brand-dark: #212529;
            --brand-light: #f8fbff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--brand-light);
            color: #333;
            overflow-x: hidden;
        }

        /* --- TYPOGRAPHY --- */
        .text-orange {
            color: var(--brand-orange) !important;
        }

        .bg-orange {
            background-color: var(--brand-orange) !important;
        }

        .font-teko {
            font-family: 'Teko', sans-serif;
        }

        .section-title {
            font-family: 'Teko', sans-serif;
            font-weight: 700;
            font-style: italic;
            text-transform: uppercase;
            font-size: 3rem;
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        /* --- NAVBAR --- */
        .navbar {
            padding: 15px 0;
            transition: all 0.4s ease;
        }

        .navbar-brand {
            font-family: 'Teko', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            font-style: italic;
            line-height: 1;
            transition: 0.3s;
        }

        .nav-link {
            font-weight: 600;
            font-size: 0.95rem;
            text-transform: uppercase;
            padding: 0 15px !important;
            transition: 0.3s;
            letter-spacing: 0.5px;
        }

        .navbar-transparent {
            background-color: transparent !important;
            box-shadow: none !important;
            padding: 25px 0;
        }

        .navbar-transparent .nav-link,
        .navbar-transparent .navbar-brand {
            color: white !important;
        }

        .navbar-transparent .navbar-toggler-icon {
            filter: invert(1);
        }

        .navbar-scrolled {
            background-color: white !important;
            padding: 12px 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08) !important;
        }

        .navbar-scrolled .nav-link {
            color: #555 !important;
        }

        .navbar-scrolled .navbar-brand {
            color: var(--brand-dark) !important;
        }

        .navbar-scrolled .nav-link:hover,
        .navbar-scrolled .nav-link.active {
            color: var(--brand-orange) !important;
        }

        .btn-nav {
            background-color: var(--brand-orange);
            color: white;
            font-weight: 700;
            border-radius: 6px;
            padding: 8px 25px;
            text-transform: uppercase;
            border: 2px solid var(--brand-orange);
            font-family: 'Teko', sans-serif;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
            transition: 0.3s;
        }

        .btn-nav:hover {
            background-color: transparent;
            color: var(--brand-orange);
        }

        .navbar-transparent .btn-nav:hover {
            border-color: white;
            color: white;
        }

        /* --- HERO SECTION --- */
        .hero-section {
            position: relative;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            overflow: hidden;
            padding-top: 80px;
        }

        .hero-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .welcome-badge {
            border-left: 4px solid var(--brand-orange);
            padding-left: 15px;
            color: var(--brand-orange);
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 0.85rem;
            margin-bottom: 20px;
            display: inline-block;
        }

        .hero-title {
            font-family: 'Teko', sans-serif;
            font-size: 4.5rem;
            font-weight: 700;
            font-style: italic;
            line-height: 0.9;
            text-transform: uppercase;
            margin-bottom: 25px;
            color: white;
        }

        .hero-desc {
            font-size: 1.05rem;
            font-weight: 300;
            margin-bottom: 40px;
            color: #ccc;
            line-height: 1.6;
        }

        @keyframes float-img {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .hero-img-2d {
            width: 100%;
            max-width: 550px;
            height: auto;
            animation: float-img 4s ease-in-out infinite;
            filter: drop-shadow(0 20px 30px rgba(0, 0, 0, 0.5));
        }

        .btn-hero {
            background-color: var(--brand-orange);
            color: white;
            font-family: 'Teko', sans-serif;
            font-size: 1.3rem;
            font-weight: 600;
            font-style: italic;
            padding: 10px 35px;
            border: none;
            border-radius: 6px;
            transition: 0.3s;
            text-transform: uppercase;
            text-decoration: none;
            box-shadow: 0 10px 20px rgba(254, 107, 0, 0.3);
        }

        .btn-hero:hover {
            background-color: #e05e00;
            color: white;
            transform: translateY(-3px);
        }

        .btn-hero-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
            font-family: 'Teko', sans-serif;
            font-size: 1.3rem;
            font-weight: 600;
            font-style: italic;
            padding: 8px 30px;
            border-radius: 6px;
            text-transform: uppercase;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-hero-outline:hover {
            background: white;
            color: var(--brand-orange);
            border-color: white;
        }

        /* --- CARDS & ALUR --- */
        .card-materi,
        .card-alur {
            border: none;
            border-radius: 12px;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
            overflow: hidden;
            height: 100%;
        }

        .card-materi:hover,
        .card-alur:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .card-title-custom {
            font-family: 'Teko', sans-serif;
            font-weight: 700;
            font-size: 1.75rem;
            margin-bottom: 15px;
            line-height: 1;
        }

        .card-icon-wrapper {
            height: 180px;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ccc;
        }

        /* === IMAGE MATERI LATIHAN === */
        .materi-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* gambar tidak gepeng */
            transition: 0.3s;
        }

        .card-materi:hover .materi-img {
            transform: scale(1.05);
        }

        /* ===== GALERI LATIHAN ===== */
        .gallery-card {
            width: 100%;
            height: 220px;
            /* ukuran seragam */
            overflow: hidden;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            background: #f5f5f5;
        }

        .gallery-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* POTONG rapi, tidak gepeng */
            transition: 0.4s ease;
        }

        .gallery-card:hover img {
            transform: scale(1.08);
        }



        /* --- STYLE ALUR YANG DIPERBAIKI --- */
        #alur {
            background-color: var(--brand-orange);
            /* Background Oranye Penuh */
            color: white;
            position: relative;
        }

        /* Kartu di dalam section Alur */
        .card-alur {
            background: white;
            /* Kartu Putih */
            color: #333;
            /* Teks Hitam/Gelap */
            border-radius: 15px;
            padding: 40px 25px;
            text-align: center;
            height: 100%;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        /* Ikon di dalam kartu Alur */
        .alur-icon {
            width: 80px;
            height: 80px;
            background-color: var(--brand-orange);
            /* Lingkaran Oranye */
            color: white;
            /* Ikon Putih */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
            font-size: 2rem;
            box-shadow: 0 5px 15px rgba(254, 107, 0, 0.3);
        }

        /* Tombol Putih di Section Alur */
        .btn-white-orange {
            background-color: white;
            color: var(--brand-orange);
            font-family: 'Teko', sans-serif;
            font-size: 1.3rem;
            font-weight: 700;
            font-style: italic;
            padding: 12px 40px;
            border-radius: 6px;
            border: none;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
            text-transform: uppercase;
            text-decoration: none;
            display: inline-block;
        }

        .btn-white-orange:hover {
            background-color: #f8f9fa;
            color: #e05e00;
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        /* ================= GALERI LATIHAN SLIDER ================= */
        .gallery-slider-wrapper {
            position: relative;
        }

        .gallery-slider {
            display: flex;
            gap: 24px;
            overflow-x: auto;
            scroll-behavior: smooth;
            padding: 10px 5px;
        }

        .gallery-slider::-webkit-scrollbar {
            display: none;
        }

        .gallery-item {
            min-width: 320px;
            flex: 0 0 auto;
        }

        .gallery-card {
            border-radius: 18px;
            overflow: hidden;
            background: white;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .gallery-card:hover {
            transform: translateY(-8px);
        }

        .gallery-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        /* Arrow Button */
        .gallery-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: white;
            border: none;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            cursor: pointer;
            z-index: 5;
            transition: 0.3s;
        }

        .gallery-arrow:hover {
            background: var(--brand-orange);
            color: white;
        }

        .gallery-arrow.left {
            left: -20px;
        }

        .gallery-arrow.right {
            right: -20px;
        }

        @media (max-width: 768px) {
            .gallery-item {
                min-width: 260px;
            }

            .gallery-arrow {
                display: none;
                /* swipe natural di HP */
            }
        }

        /* --- FOOTER --- */
        footer {
            background-color: #1a1a1a;
            color: #aaa;
            padding: 60px 0 20px;
            border-top: 6px solid var(--brand-orange);
        }

        /* MOBILE RESPONSIVE */
        @media (max-width: 991px) {
            .hero-section {
                text-align: center;
                padding: 120px 0 60px 0;
                height: auto;
                min-height: auto;
            }

            .hero-title {
                font-size: 3rem;
            }

            .section-title {
                font-size: 2.5rem;
            }

            .welcome-badge {
                border-left: none;
                border-bottom: 4px solid var(--brand-orange);
                padding-left: 0;
                padding-bottom: 5px;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-img-2d {
                margin-top: 40px;
                max-width: 80%;
            }

            .Galery-img-container {
                margin-bottom: 20px;
            }

            .navbar-collapse {
                background-color: white;
                padding: 20px;
                border-radius: 10px;
                margin-top: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }

            .navbar-transparent .nav-link,
            .navbar-transparent .navbar-brand {
                color: #333 !important;
            }

            .navbar-transparent .navbar-brand {
                color: white !important;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top navbar-transparent" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="#">
                <span class="text-orange"><i class="fa-solid fa-table-tennis-paddle-ball"></i> TENNIS</span>INKUY
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav gap-3">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#latihan">Program</a></li>
                    <li class="nav-item"><a class="nav-link" href="#alur">Pendaftaran</a></li>
                    <li class="nav-item"><a class="nav-link" href="#galery">Galery</a></li>
                </ul>
            </div>
            <div class="d-none d-lg-block dropdown">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="login.php" class="btn btn-nav">
                        LOGIN <i class="fa-solid fa-right-to-bracket ms-1"></i>
                    </a>
                <?php else: ?>
                    <button class="btn btn-nav dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-user me-1"></i>
                        <?= htmlspecialchars($_SESSION['nama']) ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><a class="dropdown-item" href="daftar.php">Daftar Kursus</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger" href="logout.php">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                <?php endif; ?>
            </div>

        </div>
    </nav>

    <section class="hero-section" id="home">
        <div class="hero-pattern"></div>
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="welcome-badge">SELAMAT DATANG DI TENNISINKUY</div>
                    <h1 class="hero-title">
                        KURSUS <span class="text-orange">TENNIS</span><br>
                        MEJA TERBAIK
                    </h1>
                    <p class="hero-desc">
                        Hanya di TennisInKuy, kami membantu anak mengembangkan kemampuan dan kepercayaan diri sejak dini melalui latihan tenis meja yang terarah dan menyenangkan.
                    </p>
                    <div class="d-flex gap-3 flex-wrap hero-buttons">
                        <a href="cek_login.php" class="btn btn-hero">DAFTAR SEKARANG</a>
                        <a href="#latihan" class="btn btn-hero-outline">LIHAT PROGRAM</a>
                    </div>

                    <div class="d-flex gap-4 mt-5 text-white-50 small flex-wrap justify-content-center justify-content-lg-start">
                        <div class="d-flex align-items-center gap-2"><i class="fa-solid fa-check text-orange"></i> Coach Berpengalaman</div>
                        <div class="d-flex align-items-center gap-2"><i class="fa-solid fa-check text-orange"></i> Waktu Fleksibel </div>
                        <div class="d-flex align-items-center gap-2"><i class="fa-solid fa-check text-orange"></i> Latihan Seru & Aman</div>
                    </div>
                </div>

                <div class="col-lg-6 text-center">
                    <img src="assets/tenis 1.png"
                        alt="Ilustrasi Tenis Meja"
                        class="hero-img-2d">
                </div>
            </div>
        </div>
    </section>

    <section id="latihan" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <span class="text-orange fw-bold ls-1 small">PROGRAM KAMI</span>
                <h2 class="section-title text-dark">MATERI <span class="text-orange">LATIHAN</span></h2>
                <div class="mx-auto bg-orange rounded" style="width: 70px; height: 5px;"></div>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-materi">
                        <div class="card-icon-wrapper">
                            <img src="assets/teknik dasar.png" alt="Teknik Dasar" class="materi-img">
                        </div>

                        <div class="card-body text-center p-4">
                            <h4 class="card-title-custom mb-3">TEKNIK DASAR</h4>
                            <p class="text-muted small">Penguasaan grip, stance, footwork, forehand, dan backhand drive yang benar.</p>
                            <hr class="w-25 mx-auto border-orange opacity-100">
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-materi">
                        <div class="card-icon-wrapper">
                            <img src="assets/tennis 2.png" alt="Fisik & Refleks" class="materi-img">
                        </div>

                        <div class="card-body text-center p-4">
                            <h4 class="card-title-custom mb-3">FISIK & REFLEKS</h4>
                            <p class="text-muted small">Meningkatkan kecepatan reaksi, kelincahan kaki, dan stamina bermain.</p>
                            <hr class="w-25 mx-auto border-orange opacity-100">
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-materi">
                        <div class="card-icon-wrapper">
                            <img src="assets/SG.png" alt="Strategi Game" class="materi-img">
                        </div>
                        <div class="card-body text-center p-4">
                            <h4 class="card-title-custom mb-3">STRATEGI GAME</h4>
                            <p class="text-muted small">Taktik servis, penerimaan servis, dan pola serangan mematikan.</p>
                            <hr class="w-25 mx-auto border-orange opacity-100">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <section id="alur" class="py-5">
        <div class="container py-5 position-relative z-2">
            <div class="text-center mb-5">
                <h2 class="section-title text-white">CARA <span class="text-white">BERGABUNG</span></h2>
                <p class="text-white opacity-75">3 Langkah mudah untuk memulai daftar kursus tenis meja Anda.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-alur">
                        <div class="alur-icon"><i class="fa-solid fa-file-pen"></i></div>
                        <h4 class="card-title-custom mb-2">1. ISI FORMULIR</h4>
                        <p class="text-muted small">Lengkapi data diri Anda pada form pendaftaran online.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-alur">
                        <div class="alur-icon"><i class="fa-solid fa-qrcode"></i></div>
                        <h4 class="card-title-custom mb-2">2. BAYAR QRIS</h4>
                        <p class="text-muted small">Pembayaran mudah & otomatis via scan QRIS.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-alur">
                        <div class="alur-icon"><i class="fa-solid fa-check-circle"></i></div>
                        <h4 class="card-title-custom mb-2">3. KONFIRMASI</h4>
                        <p class="text-muted small">Konfirmasi ke admin via WhatsApp dan siap latihan.</p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="cek_login.php" class="btn-white-orange">
                    DAFTAR SEKARANG JUGA <i class="fa-solid fa-paper-plane ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <section id="galery" class="py-5 bg-light">
        <div class="container py-5">

            <div class="text-center mb-5">
                <h2 class="section-title">
                    GALERI <span class="text-orange">LATIHAN</span>
                </h2>
                <p class="text-muted">
                    Dokumentasi kegiatan latihan peserta TennisInKuy
                </p>
            </div>

            <div class="gallery-slider-wrapper">

                <!-- Arrow Left -->
                <button class="gallery-arrow left" onclick="slideGallery(-1)">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <!-- Slider -->
                <div class="gallery-slider" id="gallerySlider">
                    <?php while ($g = mysqli_fetch_assoc($galeri)): ?>
                        <div class="gallery-item">
                            <div class="gallery-card">
                                <img src="assets/galeri/<?= $g['foto'] ?>" alt="Galeri Latihan">
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <!-- Arrow Right -->
                <button class="gallery-arrow right" onclick="slideGallery(1)">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

            </div>

        </div>
    </section>

    

    <footer>
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4">
                    <h4 class="font-teko text-white fs-2 fst-italic"><span class="text-orange">TENNIS</span>INKUY</h4>
                    <p class="small mt-3">Tempat belajar tenis meja yang seru untuk anak, membangun skill, disiplin, dan sportivitas sejak dini.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="text-white fs-5"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-6">
                    <h5 class="font-teko text-orange fs-4 mb-3">NAVIGASI</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><a href="#home" class="text-white-50 text-decoration-none hover-orange">Home</a></li>
                        <li><a href="#latihan" class="text-white-50 text-decoration-none hover-orange">Program</a></li>
                        <li><a href="#alur" class="text-white-50 text-decoration-none hover-orange">Pendaftaran</a></li>
                        <li><a href="#galery" class="text-white-50 text-decoration-none hover-orange">Galery</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-6">
                    <h5 class="font-teko text-orange fs-4 mb-3">KONTAK & ALAMAT</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2 text-white-50 small">
                        <li><i class="fa-brands fa-whatsapp me-2"></i> +62 812-3456-7890</li>
                        <li><i class="fa-solid fa-location-dot me-2"></i> JL. Lintas Bungin Desa Purajaya, Kec. Kebun Tebu, Kab. Lampung Barat (Depan Pasar Minggu Toko Gina)</li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5 class="font-teko text-orange fs-4 mb-3">JAM LATIHAN</h5>
                    <p class="text-white-50 small mb-1">Selasa - Kamis: 08.00 - 20.00</p>
                </div>
            </div>
            <hr class="border-secondary my-5">
            <div class="text-center text-white-50 small">© <?= date('Y') ?> TennisInKuy. All rights reserved.</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const mainNav = document.getElementById('mainNav');

        function updateNavbar() {
            if (window.scrollY > 50) {
                mainNav.classList.add('navbar-scrolled');
                mainNav.classList.remove('navbar-transparent');
            } else {
                mainNav.classList.remove('navbar-scrolled');
                mainNav.classList.add('navbar-transparent');
            }
        }
        window.addEventListener('scroll', updateNavbar);
        window.addEventListener('load', updateNavbar);

        const slider = document.getElementById('gallerySlider');

        function slideGallery(direction) {
            const scrollAmount = 340;
            slider.scrollLeft += direction * scrollAmount;
        }
    </script>

</body>

</html>