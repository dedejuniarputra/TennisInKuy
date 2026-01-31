<?php
session_start();

// Cek Session (Sesuai logika Anda sebelumnya)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 2) {
    header("Location: login.php");
    exit;
}

include 'config.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran | TennisInKuy</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Teko:ital,wght@0,400;0,500;0,600;0,700;1,700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        /* --- STYLE GLOBAL (SAMA DENGAN INDEX) --- */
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
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
            /* Agar footer selalu di bawah */
            padding-top: 100px;
            /* Spacer agar tidak tertutup navbar fixed */
            padding-bottom: 60px;
        }

        /* --- UTILITIES --- */
        .text-orange {
            color: var(--brand-orange) !important;
        }

        .bg-orange {
            background-color: var(--brand-orange) !important;
        }

        .font-teko {
            font-family: 'Teko', sans-serif;
        }

        /* --- NAVBAR (STYLE SOLID WHITE - KONSISTEN) --- */
        .navbar {
            padding: 15px 0;
            background-color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            /* Shadow halus */
            transition: all 0.4s ease;
        }

        .navbar-brand {
            font-family: 'Teko', sans-serif;
            font-size: 2.2rem;
            font-weight: 700;
            font-style: italic;
            line-height: 1;
            color: var(--brand-dark);
        }

        .nav-link {
            font-weight: 600;
            font-size: 0.95rem;
            text-transform: uppercase;
            color: #555;
            padding: 0 15px !important;
            transition: 0.3s;
            letter-spacing: 0.5px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--brand-orange);
        }

        /* Tombol Navbar (WhatsApp/Akun) */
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
            text-decoration: none;
        }

        .btn-nav:hover {
            background-color: transparent;
            color: var(--brand-orange);
        }

        /* --- FORM STYLE (SAMA SEPERTI SEBELUMNYA) --- */
        .card-daftar {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            background-color: white;
        }

        .form-section {
            padding: 40px;
        }

        .form-title {
            font-family: 'Teko', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--brand-dark);
            margin-bottom: 5px;
            line-height: 1;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            color: #000000;
            margin-bottom: 5px;
        }

        .form-control,
        .form-select {
            line-height: 1.4;
            background-clip: padding-box;
        }


        .form-control:focus,
        .form-select:focus {
            border-color: var(--brand-orange);
            box-shadow: 0 0 0 0.2rem rgba(254, 107, 0, 0.15);
            background-color: white;
        }

        /* --- INFO SECTION (KANAN) --- */
        .info-section {
            background-color: #f9f9f9;
            padding: 40px;
            border-left: 1px solid #eee;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .info-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-top: 4px solid var(--brand-orange);
            margin-bottom: 20px;
        }

        .price-tag {
            font-family: 'Teko', sans-serif;
            font-size: 3rem;
            font-weight: 700;
            color: var(--brand-orange);
            line-height: 1;
        }

        .meeting-count {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--brand-dark);
        }

        .qr-container {
            text-align: center;
            background: white;
            padding: 20px;
            border-radius: 12px;
            border: 2px dashed #ddd;
        }

        .qr-img {
            max-width: 180px;
            width: 100%;
            height: auto;
            margin-bottom: 10px;
        }

        .btn-orange-block {
            background-color: var(--brand-orange);
            color: white;
            font-family: 'Teko', sans-serif;
            font-size: 1.4rem;
            font-weight: 600;
            padding: 10px;
            border-radius: 8px;
            border: none;
            width: 100%;
            transition: 0.3s;
            text-transform: uppercase;
            margin-top: 20px;
        }

        .btn-orange-block:hover {
            background-color: #e05e00;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(254, 107, 0, 0.2);
        }

        /* ===== CUSTOM SELECT ===== */
        .custom-select {
            position: relative;
            width: 100%;
        }

        .custom-select-trigger {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #eee;
            background-color: #fcfcfc;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .custom-select-trigger::after {
            content: "▼";
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.7rem;
            color: #666;
        }

        .custom-options {
            position: absolute;
            top: calc(100% + 5px);
            left: 0;
            width: 100%;
            background: white;
            border-radius: 10px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, .1);
            overflow: hidden;
            display: none;
            z-index: 999;
        }

        .custom-option {
            padding: 12px 15px;
            cursor: pointer;
            transition: .2s;
        }

        .custom-option:hover {
            background-color: #fe6b00;
            color: white;
        }

        /* ===== LOKASI LATIHAN (FORM PENDAFTARAN) ===== */
        .lokasi-form-section {
            padding: 40px 0 20px;
        }

        .lokasi-form-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 22px 28px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
            display: flex;
            align-items: center;
            gap: 22px;

            /* 🔑 KUNCI UTAMA */
            max-width: 820px;
            /* SESUAI CARD FORM */
            width: 100%;
            margin: 0 auto;
        }


        .lokasi-form-img img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 14px;
        }

        .lokasi-form-text h5 {
            font-weight: 700;
            margin-bottom: 6px;
            color: #212529;
        }

        .lokasi-form-text p {
            margin: 0;
            font-size: 0.95rem;
            color: #555;
            line-height: 1.6;
        }

        .lokasi-form-text span {
            font-size: 0.85rem;
            color: #888;
        }

        .jam-latihan {
            margin-left: auto;
            text-align: right;
            border-left: 1px solid #eee;
            padding-left: 20px;
            min-width: 150px;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .lokasi-form-card {
                flex-direction: column;
                text-align: center;
            }

            .lokasi-form-img img {
                width: 80px;
                height: 80px;
            }

            .lokasi-form-card {
                max-width: 780px;
            }

            .jam-latihan {
                width: 100%;
            }
        }

        /* --- FOOTER (SAMA DENGAN INDEX) --- */
        footer {
            background-color: #1a1a1a;
            color: #aaa;
            padding: 60px 0 20px;
            border-top: 6px solid var(--brand-orange);
            margin-top: auto;
        }

        @media (max-width: 991px) {
            .info-section {
                border-left: none;
                border-top: 1px solid #eee;
            }

            .navbar-collapse {
                background-color: white;
                padding: 20px;
                border-radius: 10px;
                margin-top: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span class="text-orange"><i class="fa-solid fa-table-tennis-paddle-ball"></i> TENNIS</span>INKUY
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav gap-3">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#latihan">Program</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">Pendaftaran</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#galery">Galery</a></li>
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

    <main>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <div class="card card-daftar">
                        <div class="row g-0">

                            <div class="col-lg-7 form-section">
                                <div class="mb-4">
                                    <h2 class="form-title">FORMULIR <span class="text-orange">PENDAFTARAN</span></h2>
                                    <p class="text-muted small">Lengkapi data diri Anda untuk memulai kursus.</p>
                                </div>

                                <form action="proses_daftar.php" method="POST">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Nama Lengkap Anak</label>
                                            <input type="text" name="nama" class="form-control" placeholder="Nama anak" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Umur Anak (Tahun)</label>
                                            <input type="number" name="umur" class="form-control" placeholder="Contoh: 17" min="5" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Nomor WhatsApp Orang Tua</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-brands fa-whatsapp"></i></span>
                                            <input type="text" name="hp" class="form-control border-start-0 ps-0" placeholder="08xxxxxxxxxx" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Alamat Domisili</label>
                                        <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap..." required></textarea>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label">Pilih Level Kursus</label>
                                        <!-- SELECT ASLI (DISIMPAN, JANGAN DIHAPUS) -->
                                        <select name="paket" id="paketSelect" class="form-select d-none" required onchange="updateInfoPaket()">
                                            <option value="" data-harga="0" data-pertemuan="-">-- Pilih Level --</option>
                                            <option value="Pemula" data-harga="50.000" data-pertemuan="8x Pertemuan/bulan">
                                                Level Pemula (Basic)
                                            </option>
                                            <option value="Menengah" data-harga="80.000" data-pertemuan="8x Pertemuan/bulan">
                                                Level Menengah (Intermediate)
                                            </option>
                                        </select>

                                        <!-- CUSTOM DROPDOWN -->
                                        <div class="custom-select">
                                            <div class="custom-select-trigger" id="customTrigger">
                                                -- Pilih Level --
                                            </div>
                                            <div class="custom-options">
                                                <div class="custom-option" data-value="Pemula">
                                                    Level Pemula (Basic)
                                                </div>
                                                <div class="custom-option" data-value="Menengah">
                                                    Level Menengah (Intermediate)
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <button type="submit" class="btn btn-orange-block">
                                        LANJUT KONFIRMASI PEMBAYARAN <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </button>
                                </form>
                            </div>

                            <div class="col-lg-5 info-section pt-0">

                                <div>
                                    <h5 class="fw-bold font-teko fs-4 mb-1 text-black">RINCIAN BIAYA</h5>
                                    <div class="info-card">
                                        <div class="text-center">
                                            <p class="text-muted small mb-1 text-uppercase ls-1">Total Tagihan</p>
                                            <div class="price-tag" id="displayHarga">Rp 0</div>
                                            <hr class="my-2 opacity-10">
                                            <div class="d-flex align-items-center justify-content-center gap-2 mt-2">
                                                <i class="fa-solid fa-calendar-check text-orange"></i>
                                                <span class="meeting-count" id="displayPertemuan">- Pertemuan/bulan</span>
                                            </div>
                                        </div>
                                    </div>
                                    <small class="text-muted d-block mb-1">
                                        *Pertemuan dilakukan 2 kali seminggu, durasi 120 menit per pertemuan.
                                    </small>
                                </div>
                                <br>

                                <div>
                                    <h5 class="fw-bold font-teko fs-4 mb-1 text-black">METODE PEMBAYARAN</h5>
                                    <small class="text-muted d-block mb-1">
                                        *Scan barcode lalu kirimkan bukti pembayaran.
                                    </small>

                                    <div class="qr-container">
                                        <p class="small text-muted mb-2">Scan QRIS di bawah ini:</p>

                                        <img src="assets/QRISS.jpg"
                                            alt="QRIS Code" class="qr-img">

                                        <div class="d-flex align-items-center justify-content-center gap-2 mt-2">
                                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a2/Logo_QRIS.svg/1200px-Logo_QRIS.svg.png" alt="Logo QRIS" style="height: 20px;">
                                            <span class="fw-bold small text-secondary">TennisInKuy Official</span>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== LOKASI LATIHAN (HALAMAN PENDAFTARAN) ===== -->
        <section class="lokasi-form-section">
            <div class="container">
                <div class="lokasi-form-card">
                    <div class="lokasi-form-img">
                        <!-- GANTI GAMBAR SESUAI ASSET KAMU -->
                        <img src="assets/1.png" alt="Lokasi Latihan">
                    </div>
                    <div class="lokasi-form-text">
                        <h5>
                            <i class="fa-solid fa-location-dot text-orange me-2"></i>
                            Lokasi Latihan
                        </h5>
                        <p>
                            JL. Lintas Bungin, Desa Purajaya<br>
                            Kec. Kebun Tebu, Kab. Lampung Barat<br>
                            <span>Depan Pasar Minggu – Toko Gina</span>
                        </p>
                    </div>

                    <!-- KANAN: JAM LATIHAN -->
                    <div class="jam-latihan">
                        <h6 class="fw-bold mb-2">
                            <i class="fa-solid fa-clock text-orange me-2"></i>
                            Jam Latihan
                        </h6>
                        <p class="mb-1"><strong>Selasa & Kamis</strong></p>
                        <p class="mb-1">14.00 – 16.00 WIB</p>
                        <small class="text-muted">2x seminggu • 120 menit / sesi</small>
                    </div>
                </div>
            </div>
        </section>


    </main>

    <footer>
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4">
                    <h4 class="font-teko text-white fs-2 fst-italic"><span class="text-orange">TENNIS</span>INKUY</h4>
                    <p class="small mt-3">
                        Tempat belajar tenis meja yang seru untuk anak, membangun skill, disiplin, dan sportivitas sejak dini.
                    </p>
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
            <div class="text-center text-white-50 small">
                © <?= date('Y') ?> TennisInKuy. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function updateInfoPaket() {
            var select = document.getElementById("paketSelect");
            var selectedOption = select.options[select.selectedIndex];

            var harga = selectedOption.getAttribute("data-harga");
            var pertemuan = selectedOption.getAttribute("data-pertemuan");

            if (harga && harga !== "0") {
                document.getElementById("displayHarga").innerText = "Rp " + harga;
                document.getElementById("displayHarga").classList.remove("text-muted");
                document.getElementById("displayHarga").classList.add("text-orange");
            } else {
                document.getElementById("displayHarga").innerText = "Rp 0";
                document.getElementById("displayHarga").classList.add("text-muted");
            }

            if (pertemuan && pertemuan !== "-") {
                document.getElementById("displayPertemuan").innerText = pertemuan;
            } else {
                document.getElementById("displayPertemuan").innerText = "- Pertemuan";
            }
        }

        const trigger = document.getElementById('customTrigger');
        const optionsBox = document.querySelector('.custom-options');
        const options = document.querySelectorAll('.custom-option');
        const realSelect = document.getElementById('paketSelect');

        trigger.addEventListener('click', () => {
            optionsBox.style.display =
                optionsBox.style.display === 'block' ? 'none' : 'block';
        });

        options.forEach(option => {
            option.addEventListener('click', () => {
                const value = option.getAttribute('data-value');
                const text = option.innerText;

                trigger.innerText = text;
                realSelect.value = value;

                // Trigger event onchange select asli
                realSelect.dispatchEvent(new Event('change'));

                optionsBox.style.display = 'none';
            });
        });

        // Klik di luar dropdown → tutup
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.custom-select')) {
                optionsBox.style.display = 'none';
            }
        });
    </script>

</body>

</html>