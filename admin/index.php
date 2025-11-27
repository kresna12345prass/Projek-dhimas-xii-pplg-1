<?php
session_start();

// === AUTH GUARD ===
// Cek apakah user sudah login dan rolenya admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../acount/login.php");
    exit;
}
// ==================

// Panggil koneksi database
require "../config/koneksi.php";

// === PENGAMBILAN DATA DINAMIS DARI DATABASE ===

// 1. Total Pendaftar
$total_pendaftar = $conn->query("SELECT COUNT(id) AS total FROM pendaftar")->fetch_assoc()['total'];

// 2. Diterima (LULUS)
$total_diterima = $conn->query("SELECT COUNT(id) AS total FROM pendaftar WHERE status = 'LULUS'")->fetch_assoc()['total'];

// 3. Ditolak (TIDAK_LULUS)
$total_ditolak = $conn->query("SELECT COUNT(id) AS total FROM pendaftar WHERE status = 'TIDAK_LULUS'")->fetch_assoc()['total'];

// 4. Total Pembayaran Masuk
$query_payment = $conn->query("SELECT SUM(jumlah) AS total FROM pembayaran WHERE status = 'DITERIMA'");
$total_pembayaran = $query_payment->fetch_assoc()['total'] ?? 0;

// 5. Total Jurusan
$total_jurusan = $conn->query("SELECT COUNT(id) AS total FROM jurusan")->fetch_assoc()['total'];

// 6. Total User Staf (selain pendaftar)
$total_user = $conn->query("SELECT COUNT(id) AS total FROM pengguna WHERE role != 'pendaftar'")->fetch_assoc()['total'];

// 7. Pendaftar Terbaru (Table)
$query_terbaru = $conn->query("
    SELECT p.no_pendaftaran, pds.nama, p.status, j.nama AS jurusan, p.tanggal_daftar
    FROM pendaftar p
    JOIN pendaftar_data_siswa pds ON p.id = pds.pendaftar_id
    JOIN jurusan j ON p.jurusan_id = j.id
    ORDER BY p.tanggal_daftar DESC
    LIMIT 5
");
$pendaftar_terbaru = $query_terbaru->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PPDB</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Logo -->
    <link rel="icon" type="image/png" href="../img/logo SMK.png">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ecf0f5;
            margin: 0;
            overflow-x: hidden;
        }

        /* --- SIDEBAR STYLE --- */
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #222d32; /* Warna gelap seperti gambar */
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: all 0.3s;
        }

        .sidebar-header {
            background-color: #367fa9; /* Biru header sidebar */
            padding: 15px;
            color: white;
            text-align: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .user-panel {
            padding: 20px;
            background-color: #1a2226;
            color: white;
            display: flex;
            align-items: center;
            border-bottom: 1px solid #4b646f;
        }
        .user-panel img {
            width: 45px; height: 45px; border-radius: 50%; margin-right: 15px;
        }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #b8c7ce; }
        .user-info i { color: #3c763d; margin-right: 3px; }

        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li { border-left: 3px solid transparent; }
        .sidebar-menu li.header {
            color: #4b646f; background: #1a2226; padding: 10px 25px 10px 15px;
            font-size: 12px; text-transform: uppercase;
        }
        .sidebar-menu li a {
            color: #b8c7ce; text-decoration: none; display: block; padding: 12px 15px;
            font-size: 0.95rem; border-bottom: 1px solid rgba(255,255,255,0.02);
        }
        .sidebar-menu li a:hover, .sidebar-menu li.active a {
            background-color: #1e282c; color: white; border-left-color: #3c8dbc;
        }
        .sidebar-menu i { width: 25px; }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
        }

        .page-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 20px;
        }
        .page-title { font-size: 1.5rem; font-weight: 600; color: #333; }

        /* --- DASHBOARD TILES (KOTAK WARNA) --- */
        .small-box {
            border-radius: 2px;
            position: relative;
            display: block;
            margin-bottom: 20px;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1);
            color: white;
            overflow: hidden;
        }
        .small-box .inner { padding: 15px; }
        .small-box h3 { font-size: 38px; font-weight: bold; margin: 0 0 10px 0; white-space: nowrap; }
        .small-box p { font-size: 15px; margin: 0; }
        .small-box .icon {
            position: absolute; top: -10px; right: 10px; z-index: 0;
            font-size: 90px; color: rgba(0,0,0,0.15);
            transition: all 0.3s linear;
        }
        .small-box:hover .icon { font-size: 95px; transform: scale(1.1); }
        .small-box-footer {
            position: relative; text-align: center; padding: 3px 0;
            color: rgba(255,255,255,0.8); display: block; z-index: 10;
            background: rgba(0,0,0,0.1); text-decoration: none;
        }
        .small-box-footer:hover { color: white; background: rgba(0,0,0,0.15); }

        /* WARNA TILES */
        .bg-aqua { background-color: #00c0ef !important; }
        .bg-green { background-color: #00a65a !important; }
        .bg-yellow { background-color: #f39c12 !important; }
        .bg-red { background-color: #dd4b39 !important; }
        .bg-purple { background-color: #605ca8 !important; }
        .bg-teal { background-color: #39cccc !important; }

        /* --- TABLE CARD --- */
        .box {
            position: relative; border-radius: 3px; background: #ffffff;
            border-top: 3px solid #d2d6de; margin-bottom: 20px; width: 100%;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        .box.box-info { border-top-color: #00c0ef; }
        .box-header {
            color: #444; display: block; padding: 10px; position: relative;
            border-bottom: 1px solid #f4f4f4;
        }
        .box-title { font-size: 18px; margin: 0; font-weight: 600; }
        .box-body { padding: 10px; }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-250px); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-school me-2"></i> ADMIN PANEL
    </div>
    
    <!-- User Panel -->
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random" alt="User Image">
        <div class="user-info">
            <p><?= htmlspecialchars(substr($_SESSION['nama'], 0, 15)) ?></p>
            <span><i class="fas fa-circle"></i> Online</span>
        </div>
    </div>

    <!-- Menu -->
    <ul class="sidebar-menu">
        <li class="header">MENU UTAMA</li>
        <li class="active"><a href="index.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
        <li><a href="validasi.php"><i class="fas fa-check-double"></i> <span>Validasi Final</span></a></li>
        <li><a href="data_master.php"><i class="fas fa-database"></i> <span>Data Master</span></a></li>
        <li><a href="data_users.php"><i class="fas fa-users-cog"></i> <span>Manajemen User</span></a></li>
        
        <li class="header">LAPORAN</li>
        <li><a href="rekap_keuangan.php"><i class="fas fa-file-invoice-dollar"></i> <span>Rekap Keuangan</span></a></li>
        <li><a href="rekap_wilayah.php"><i class="fas fa-map-marked-alt"></i> <span>Sebaran Wilayah</span></a></li>
        
        <li class="header">LAINNYA</li>
        <li><a href="../admin/profil.php"><i class="fas fa-user-edit"></i> <span>Edit Profil</span></a></li>
        <li><a href="../acount/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
    </ul>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    
    <div class="page-header">
        <div class="page-title">Dashboard</div>
    </div>

    <!-- ROW 1: TILES -->
    <div class="row">
        <!-- Pendaftar -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-aqua">
                <div class="inner">
                    <h3><?= $total_pendaftar ?></h3>
                    <p>Total Pendaftar</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="#" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <!-- Lulus -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3><?= $total_diterima ?></h3>
                    <p>Siswa Diterima</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <a href="#" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <!-- Jurusan -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-purple">
                <div class="inner">
                    <h3><?= $total_jurusan ?></h3>
                    <p>Jurusan Tersedia</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shapes"></i>
                </div>
                <a href="data_master.php" class="small-box-footer">Kelola Data <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <!-- Keuangan -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-red">
                <div class="inner">
                    <h3 style="font-size: 28px;">Rp <?= number_format($total_pembayaran/1000000, 1) ?>JT</h3>
                    <p>Total Dana Masuk</p>
                </div>
                <div class="icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <a href="rekap_keuangan.php" class="small-box-footer">Rekapitulasi <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <!-- ROW 2: TABLE & INFO -->
    <div class="row">
        <!-- Tabel Pendaftar Terbaru -->
        <div class="col-md-8">
            <div class="box box-info">
                <div class="box-header with-border d-flex justify-content-between align-items-center">
                    <h3 class="box-title">Pendaftar Terbaru</h3>
                    <span class="badge bg-info">Real-time</span>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>No. Reg</th>
                                    <th>Nama Siswa</th>
                                    <th>Jurusan</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($pendaftar_terbaru)): ?>
                                    <tr><td colspan="5" class="text-center">Belum ada data.</td></tr>
                                <?php else: ?>
                                    <?php foreach($pendaftar_terbaru as $p): ?>
                                    <tr>
                                        <td><span class="text-primary fw-bold"><?= htmlspecialchars($p['no_pendaftaran']) ?></span></td>
                                        <td><?= htmlspecialchars($p['nama']) ?></td>
                                        <td><?= htmlspecialchars($p['jurusan']) ?></td>
                                        <td>
                                            <?php
                                                if($p['status']=='LULUS') echo '<span class="badge bg-success">Lulus</span>';
                                                elseif($p['status']=='ADM_PASS') echo '<span class="badge bg-info">Verif Admin</span>';
                                                elseif($p['status']=='TIDAK_LULUS') echo '<span class="badge bg-danger">Gagal</span>';
                                                else echo '<span class="badge bg-secondary">Pending</span>';
                                            ?>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($p['tanggal_daftar'])) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="box-footer text-center p-2 bg-light border-top">
                    <a href="validasi.php" class="text-uppercase text-decoration-none fw-bold text-primary">Lihat Semua Pendaftar</a>
                </div>
            </div>
        </div>

        <!-- Statistik Singkat -->
        <div class="col-md-4">
            <!-- Users Box -->
            <div class="small-box bg-teal mb-3">
                <div class="inner">
                    <h3><?= $total_user ?></h3>
                    <p>User Staf Aktif</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <a href="data_users.php" class="small-box-footer">Kelola User <i class="fas fa-arrow-circle-right"></i></a>
            </div>

            <!-- Ditolak Box -->
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h3><?= $total_ditolak ?></h3>
                    <p>Siswa Tidak Lulus</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-times"></i>
                </div>
                <a href="#" class="small-box-footer">Cek Data <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>