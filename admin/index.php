<?php
session_start();
include '../config.php';

// 1. Proteksi Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: ../login.php");
    exit;
}

// 2. Logic Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pendaftaran WHERE id = '$id'");
    header("Location: index.php");
    exit;
}

// 3. Logic Edit / Konfirmasi Pembayaran (OTOMATIS AKTIF)
if (isset($_POST['update_data'])) {
    $id    = $_POST['id'];
    $nama  = $_POST['nama'];
    $paket = $_POST['paket'];

    // STATUS DISET OTOMATIS
    $status = 'Aktif';

    mysqli_query($conn, "
        UPDATE pendaftaran 
        SET nama='$nama', paket='$paket', status='$status'
        WHERE id='$id'
    ");

    header("Location: index.php");
    exit;
}


// 4. Hitung Statistik
// Total Peserta
$query_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftaran");
$total_peserta = mysqli_fetch_assoc($query_total)['total'];

// Total Penghasilan (Hanya yang status 'Aktif')
// Asumsi harga paket: Pemula=150k, Menengah=300k, Profesional=500k
$query_aktif = mysqli_query($conn, "SELECT paket FROM pendaftaran WHERE status='Aktif'");
$total_penghasilan = 0;
while ($row = mysqli_fetch_assoc($query_aktif)) {
    if ($row['paket'] == 'Pemula') $total_penghasilan += 50000;
    elseif ($row['paket'] == 'Menengah') $total_penghasilan += 80000;
}

// 5. Ambil data pendaftaran untuk tabel
// ================= SEARCH =================
$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_sql = $keyword ? "WHERE nama LIKE '%$keyword%'" : "";

// ================= PAGINATION TABEL =================
$limit_tabel = 10;
$page_tabel = isset($_GET['page_tabel']) ? (int)$_GET['page_tabel'] : 1;
$page_tabel = $page_tabel < 1 ? 1 : $page_tabel;

$start_tabel = ($page_tabel - 1) * $limit_tabel;

// TOTAL DATA (DENGAN SEARCH)
$total_data_tabel = mysqli_num_rows(
    mysqli_query($conn, "SELECT id FROM pendaftaran $search_sql")
);

$total_page_tabel = ceil($total_data_tabel / $limit_tabel);


$data = mysqli_query($conn, "
    SELECT * FROM pendaftaran
    $search_sql
    ORDER BY created_at DESC
    LIMIT $start_tabel, $limit_tabel
");

/* ================= GALERI LATIHAN ================= */

// HAPUS FOTO GALERI
if (isset($_GET['hapus_foto'])) {
    $id = $_GET['hapus_foto'];
    $get = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto FROM galeri_latihan WHERE id='$id'"));
    if ($get && file_exists("../assets/galeri/" . $get['foto'])) {
        unlink("../assets/galeri/" . $get['foto']);
    }
    mysqli_query($conn, "DELETE FROM galeri_latihan WHERE id='$id'");
    header("Location: index.php");
    exit;
}

// UPLOAD FOTO GALERI
if (isset($_POST['upload_galeri'])) {
    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    $allow = ['jpg', 'jpeg', 'png', 'webp'];

    if (in_array($ext, $allow)) {
        $file = time() . '-' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/galeri/" . $file);
        mysqli_query($conn, "INSERT INTO galeri_latihan (foto) VALUES ('$file')");
    }
    header("Location: index.php");
    exit;
}

// DATA GALERI
// ================= PAGINATION GALERI =================
$limit_galeri = 8;
$page_galeri  = isset($_GET['page_galeri']) ? (int)$_GET['page_galeri'] : 1;
$page_galeri  = max($page_galeri, 1);
$offset_galeri = ($page_galeri - 1) * $limit_galeri;

// Total foto
$total_foto = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM galeri_latihan"));
$total_page_galeri = ceil($total_foto / $limit_galeri);

// Data galeri
$galeri = mysqli_query(
    $conn,
    "SELECT * FROM galeri_latihan 
     ORDER BY created_at DESC 
     LIMIT $limit_galeri OFFSET $offset_galeri"
);


?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | TennisInKuy</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Teko:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --brand-orange: #fe6b00;
            --brand-dark: #1a1a1a;
            --brand-gray: #f4f6f9;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--brand-gray);
            color: #333;
        }

        .font-teko {
            font-family: 'Teko', sans-serif;
        }

        .text-orange {
            color: var(--brand-orange) !important;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            height: 100vh;
            background-color: var(--brand-dark);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            transition: 0.3s;
        }

        .sidebar-brand {
            padding: 30px 20px;
            font-family: 'Teko', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            font-style: italic;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            text-decoration: none;
            display: block;
            line-height: 1;
        }

        .nav-link {
            color: #ccc;
            padding: 12px 25px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .nav-link:hover,
        .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.05);
            border-left-color: var(--brand-orange);
        }

        .nav-link.active {
            color: var(--brand-orange);
            font-weight: 600;
            background-color: rgba(254, 107, 0, 0.1);
        }

        /* Content */
        .content {
            margin-left: 260px;
            padding: 40px;
        }

        /* Stat Cards */
        .stat-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        /* Table Style */
        .card-table {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            background: white;
        }

        .card-header-custom {
            padding: 20px 25px;
            background: white;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table th {
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            color: #666;
            background-color: #f8f9fa;
            border-bottom: 2px solid #eee;
            padding: 15px;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
        }

        /* Buttons & Badges */
        .btn-orange {
            background-color: var(--brand-orange);
            color: white;
            border: none;
        }

        .btn-orange:hover {
            background-color: #e05e00;
            color: white;
        }

        .badge-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .badge-active {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }

            .sidebar-brand span,
            .nav-link span {
                display: none;
            }

            .content {
                margin-left: 70px;
                padding: 20px;
            }

            .sidebar-brand {
                text-align: center;
                font-size: 1.5rem;
            }

            .nav-link {
                justify-content: center;
            }
        }

        /* =========================
   PENYESUAIAN UKURAN TEKS
   ========================= */

        /* Judul Dashboard */
        .dashboard-title {
            font-size: 1.6rem !important;
            font-weight: 700;
        }

        /* Subjudul */
        .dashboard-subtitle {
            font-size: 0.9rem;
        }

        /* Angka Statistik */
        .stat-number {
            font-size: 2rem !important;
        }

        /* Judul Card Statistik */
        .stat-label {
            font-size: 0.75rem;
        }

        /* Total Penghasilan */
        .total-income {
            font-size: 1.9rem !important;
        }

        /* Header tabel */
        .table th {
            font-size: 0.75rem;
        }

        /* Isi tabel */
        .table td {
            font-size: 0.85rem;
        }

        /* Badge status */
        .badge {
            font-size: 0.7rem;
            padding: 5px 10px;
        }

        /* Sidebar */
        .sidebar-brand {
            font-size: 1.6rem;
        }

        .nav-link {
            font-size: 0.85rem;
        }

        /* =========================
   PRINT / CETAK PDF
   ========================= */
        @media print {

            /* Hilangkan SEMUA elemen */
            body * {
                visibility: hidden;
            }

            /* Tampilkan HANYA area tabel */
            .print-area,
            .print-area * {
                visibility: visible;
            }

            /* Atur posisi agar full halaman */
            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            /* Hilangkan bayangan & margin card */
            .card {
                box-shadow: none !important;
                border-radius: 0 !important;
            }

            /* Rapikan tabel */
            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }

            th,
            td {
                border: 1px solid #000 !important;
                padding: 6px !important;
                font-size: 11px !important;
            }

            th {
                background-color: #f2f2f2 !important;
                color: #000 !important;
            }

            /* Hilangkan kolom AKSI */
            th:last-child,
            td:last-child {
                display: none;
            }

            /* Hilangkan tombol print */
            button {
                display: none !important;
            }
        }

        /* ================= GALERI DASHBOARD ================= */
        .gallery-card {
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
        }

        .gallery-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            transition: .3s;
        }

        .gallery-card:hover img {
            transform: scale(1.08);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .55);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: .3s;
        }

        .gallery-card:hover .gallery-overlay {
            opacity: 1;
        }

        .preview {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            display: none;
        }
    </style>


</head>

<body>

    <div class="sidebar">
        <a href="#" class="sidebar-brand">
            <i class="fa-solid fa-table-tennis-paddle-ball text-orange"></i> <span>TENNISINKUY</span>
        </a>
        <div class="sidebar-menu pt-4">
            <a href="index.php" class="nav-link active"><i class="fa-solid fa-chart-pie"></i> <span>Dashboard</span></a>
            <div class="mt-4 pt-4 border-top border-secondary mx-3">
                <a href="../logout.php" class="nav-link text-danger"><i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span></a>
            </div>
        </div>
    </div>

    <div class="content">

        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="font-teko dashboard-title m-0">DASHBOARD ADMIN</h2>

                <p class="text-muted m-0">Ringkasan data pendaftaran kursus.</p>
            </div>
            <div class="d-none d-md-block text-end">
                <span class="text-muted small"><?= date('l, d F Y') ?></span>
            </div>
        </div>

        <div class="row mb-5 g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card stat-card h-100">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase mb-1 stat-label">Total Peserta</h6>

                            <h2 class="font-teko fw-bold mb-0 stat-number"><?= $total_peserta ?></h2>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card stat-card h-100">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase mb-1 small fw-bold">Total Penghasilan</h6>
                            <h2 class="font-teko fw-bold mb-0 total-income text-success">

                                Rp <?= number_format($total_penghasilan, 0, ',', '.') ?>
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-table mb-5 print-area" id="pendaftar">

            <div class="card-header-custom">
                <h5 class="fw-bold m-0 font-teko fs-4">
                    <i class="fa-solid fa-list text-orange me-2"></i> DATA PENDAFTAR TERBARU
                </h5>

                <div class="d-flex gap-2 align-items-center">
                    <!-- SEARCH -->
                    <form method="GET" class="d-flex">
                        <input type="text"
                            name="search"
                            value="<?= htmlspecialchars($keyword) ?>"
                            class="form-control form-control-sm"
                            placeholder="Cari nama peserta..."
                            style="width:220px">
                    </form>

                    <!-- PRINT -->
                    <button onclick="window.print()"
                        class="btn btn-sm btn-outline-secondary">
                        <i class="fa-solid fa-print me-1"></i> Print
                    </button>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover m-0">
                        <thead>
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Nama Peserta</th>
                                <th>Level</th>
                                <th>Status</th>
                                <th>Biaya</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($data) > 0) {
                                while ($row = mysqli_fetch_assoc($data)):
                                    // Tentukan harga berdasarkan paket untuk display tabel
                                    $harga_paket = 0;
                                    if ($row['paket'] == 'Pemula') $harga_paket = 50000;
                                    elseif ($row['paket'] == 'Menengah') $harga_paket = 80000;
                            ?>
                                    <tr>
                                        <td class="ps-4 fw-bold"><?= $no++ ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama']) ?></div>
                                            <small class="text-muted"><i class="fa-brands fa-whatsapp text-success"></i> <?= $row['hp'] ?></small>
                                        </td>
                                        <td><span class="badge bg-light text-dark border"><?= $row['paket'] ?></span></td>
                                        <td>
                                            <?php if ($row['status'] == 'Pending'): ?>
                                                <span class="badge badge-pending px-3 py-1 rounded-pill">Pending</span>
                                            <?php else: ?>
                                                <span class="badge badge-active px-3 py-1 rounded-pill">Aktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-bold text-secondary">
                                            Rp <?= number_format($harga_paket, 0, ',', '.') ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-outline-primary me-1 btn-edit"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEdit"
                                                data-id="<?= $row['id'] ?>"
                                                data-nama="<?= $row['nama'] ?>"
                                                data-paket="<?= $row['paket'] ?>"
                                                data-status="<?= $row['status'] ?>">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <a href="index.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data ini?')"><i class="fa-solid fa-trash"></i></a>
                                        </td>
                                    </tr>
                            <?php endwhile;
                            } else {
                                echo "<tr><td colspan='6' class='text-center py-4 text-muted'>Belum ada data.</td></tr>";
                            } ?>
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-end p-3">
                        <?php
                        $max_links = 5;
                        $start = max(1, $page_tabel - floor($max_links / 2));
                        $end   = min($total_page_tabel, $start + $max_links - 1);
                        $start = max(1, $end - $max_links + 1);
                        ?>

                        <nav>
                            <ul class="pagination pagination-sm justify-content-end mt-3">

                                <!-- PREVIOUS -->
                                <li class="page-item <?= ($page_tabel <= 1) ? 'disabled' : '' ?>">
                                    <a class="page-link"
                                        href="?page_tabel=<?= $page_tabel - 1 ?>&search=<?= urlencode($keyword) ?>">
                                        &laquo;
                                    </a>
                                </li>

                                <?php
                                $start = max(1, $page_tabel - 2);
                                $end = min($total_page_tabel, $page_tabel + 2);

                                if ($start > 1) {
                                    echo '<li class="page-item"><a class="page-link" href="?page_tabel=1&search=' . urlencode($keyword) . '">1</a></li>';
                                    if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                }

                                for ($i = $start; $i <= $end; $i++):
                                ?>
                                    <li class="page-item <?= ($i == $page_tabel) ? 'active' : '' ?>">
                                        <a class="page-link"
                                            href="?page_tabel=<?= $i ?>&search=<?= urlencode($keyword) ?>">
                                            <?= $i ?>
                                        </a>
                                    </li>
                                <?php endfor;

                                if ($end < $total_page_tabel) {
                                    if ($end < $total_page_tabel - 1) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                    echo '<li class="page-item"><a class="page-link" href="?page_tabel=' . $total_page_tabel . '&search=' . urlencode($keyword) . '">' . $total_page_tabel . '</a></li>';
                                }
                                ?>

                                <!-- NEXT -->
                                <li class="page-item <?= ($page_tabel >= $total_page_tabel) ? 'disabled' : '' ?>">
                                    <a class="page-link"
                                        href="?page_tabel=<?= $page_tabel + 1 ?>&search=<?= urlencode($keyword) ?>">
                                        &raquo;
                                    </a>
                                </li>
                            </ul>

                        </nav>
                    </div>


                </div>
            </div>
        </div>

        <!-- ================= GALERI LATIHAN ================= -->
        <div class="card mt-5">
            <div class="card-header-custom">
                <h5 class="fw-bold m-0 font-teko fs-4">
                    <i class="fa-solid fa-images text-orange me-2"></i>
                    GALERI LATIHAN
                </h5>
            </div>

            <div class="card-body p-4">

                <!-- FORM UPLOAD -->
                <form method="POST" enctype="multipart/form-data" class="mb-4">
                    <label class="fw-bold small mb-2">Upload Foto Latihan</label>
                    <input type="file" name="foto" class="form-control mb-3" accept="image/*" onchange="previewImg(this)" required>
                    <img id="preview" class="preview mb-3">

                    <button type="submit" name="upload_galeri" class="btn btn-orange">
                        <i class="fa-solid fa-upload me-2"></i> Upload Foto
                    </button>
                </form>

                <!-- GRID FOTO -->
                <div class="row g-4">
                    <?php if (mysqli_num_rows($galeri) > 0): ?>
                        <?php while ($g = mysqli_fetch_assoc($galeri)): ?>
                            <div class="col-sm-6 col-md-4 col-lg-3">
                                <div class="gallery-card">
                                    <img src="../assets/galeri/<?= $g['foto'] ?>">
                                    <div class="gallery-overlay">
                                        <a href="?hapus_foto=<?= $g['id'] ?>"
                                            onclick="return confirm('Hapus foto ini?')"
                                            class="btn btn-danger btn-sm">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12 text-center text-muted py-4">
                            Belum ada foto latihan.
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
        <div class="d-flex justify-content-center mt-4">
            <?php
            $max_links = 5;
            $start = max(1, $page_galeri - floor($max_links / 2));
            $end   = min($total_page_galeri, $start + $max_links - 1);
            $start = max(1, $end - $max_links + 1);
            ?>

            <nav>
                <ul class="pagination pagination-sm">

                    <li class="page-item <?= ($page_galeri <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page_galeri=<?= $page_galeri - 1 ?>">«</a>
                    </li>

                    <?php if ($start > 1): ?>
                        <li class="page-item"><a class="page-link" href="?page_galeri=1">1</a></li>
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    <?php endif; ?>

                    <?php for ($i = $start; $i <= $end; $i++): ?>
                        <li class="page-item <?= ($i == $page_galeri) ? 'active' : '' ?>">
                            <a class="page-link" href="?page_galeri=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($end < $total_page_galeri): ?>
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                        <li class="page-item">
                            <a class="page-link" href="?page_galeri=<?= $total_page_galeri ?>">
                                <?= $total_page_galeri ?>
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="page-item <?= ($page_galeri >= $total_page_galeri) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page_galeri=<?= $page_galeri + 1 ?>">»</a>
                    </li>

                </ul>
            </nav>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-teko fw-bold fs-4">UPDATE DATA</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit-id">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Peserta</label>
                            <input type="text" name="nama" id="edit-nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Paket</label>
                            <select name="paket" id="edit-paket" class="form-select">
                                <option value="Pemula">Pemula</option>
                                <option value="Menengah">Menengah</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="update_data" class="btn btn-orange">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewImg(input) {
            const img = document.getElementById('preview');
            img.src = URL.createObjectURL(input.files[0]);
            img.style.display = 'block';
        }
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('edit-id').value = this.getAttribute('data-id');
                document.getElementById('edit-nama').value = this.getAttribute('data-nama');
                document.getElementById('edit-paket').value = this.getAttribute('data-paket');
                document.getElementById('edit-status').value = this.getAttribute('data-status');
            });
        });
    </script>

</body>

</html>