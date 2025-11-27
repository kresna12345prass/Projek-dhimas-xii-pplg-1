<?php
session_start();

// === AUTH GUARD ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../acount/login.php");
    exit;
}

require "../config/koneksi.php";

// === PENGAMBILAN DATA DINAMIS ===

// 1. Kartu Statistik: Total Pendaftar (Semua)
$query_total = $conn->query("SELECT COUNT(id) AS total FROM pendaftar");
$total_pendaftar = $query_total->fetch_assoc()['total'] ?? 0;

// 2. Kartu Statistik: Total Kecamatan Terdata
$query_kecamatan = $conn->query("
    SELECT COUNT(DISTINCT w.kecamatan) AS total 
    FROM pendaftar_data_siswa pds
    JOIN wilayah w ON pds.wilayah_id = w.id
");
$total_kecamatan = $query_kecamatan->fetch_assoc()['total'] ?? 0;

// 3. Tabel Rekap Wilayah (Limit 100 untuk performa)
$query_rekap = $conn->query("
    SELECT 
        w.kecamatan, 
        w.kabupaten,
        w.provinsi,
        COUNT(p.id) AS jumlah_pendaftar
    FROM pendaftar p
    JOIN pendaftar_data_siswa pds ON p.id = pds.pendaftar_id
    JOIN wilayah w ON pds.wilayah_id = w.id
    GROUP BY w.kecamatan, w.kabupaten
    ORDER BY jumlah_pendaftar DESC
    LIMIT 100
");

$rekap_wilayah = $query_rekap->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sebaran Wilayah - Admin PPDB</title>
    
    <!-- Bootstrap 5 CSS -->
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
            background-color: #222d32;
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: all 0.3s;
        }
        .sidebar-header {
            background-color: #367fa9;
            padding: 15px;
            color: white;
            text-align: center;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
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
            width: 45px; height: 45px; border-radius: 50%; margin-right: 15px; border: 2px solid #3c8dbc;
        }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #b8c7ce; }
        .user-info i { color: #3c763d; margin-right: 3px; }

        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li { border-left: 3px solid transparent; }
        .sidebar-menu li.header {
            color: #4b646f; background: #1a2226; padding: 10px 25px 10px 15px;
            font-size: 12px; text-transform: uppercase; letter-spacing: 1px;
        }
        .sidebar-menu li a {
            color: #b8c7ce; text-decoration: none; display: block; padding: 12px 15px;
            font-size: 0.95rem; border-bottom: 1px solid rgba(255,255,255,0.02);
        }
        .sidebar-menu li a:hover, .sidebar-menu li.active a {
            background-color: #1e282c; color: white; border-left-color: #3c8dbc;
        }
        .sidebar-menu i { width: 25px; text-align: center; }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 250px;
            padding: 25px;
            transition: all 0.3s;
        }

        /* --- BOX STYLE --- */
        .box {
            background: #fff; border-top: 3px solid #d2d6de; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 3px; 
            margin-bottom: 20px;
        }
        .box.box-primary { border-top-color: #3c8dbc; }
        .box-header {
            color: #333; padding: 15px; border-bottom: 1px solid #f4f4f4;
            display: flex; justify-content: space-between; align-items: center;
        }
        .box-title { font-size: 18px; margin: 0; font-weight: 600; }
        .box-body { padding: 0; }

        /* SMALL BOX (KARTU WARNA) */
        .small-box {
            border-radius: 2px; position: relative; display: block; 
            margin-bottom: 20px; box-shadow: 0 1px 1px rgba(0,0,0,0.1); color: #fff;
            overflow: hidden;
        }
        .small-box > .inner { padding: 20px; }
        .small-box h3 { font-size: 38px; font-weight: bold; margin: 0 0 10px 0; white-space: nowrap; }
        .small-box p { font-size: 15px; }
        .small-box .icon {
            position: absolute; top: -10px; right: 10px; z-index: 0; font-size: 90px; color: rgba(0,0,0,0.15);
        }
        .small-box-footer {
            position: relative; text-align: center; padding: 3px 0;
            color: rgba(255,255,255,0.8); display: block; z-index: 10;
            background: rgba(0,0,0,0.1); text-decoration: none; font-size: 0.85rem;
        }
        .small-box-footer:hover { background: rgba(0,0,0,0.15); color: #fff; }

        .bg-aqua { background-color: #00c0ef !important; }
        .bg-yellow { background-color: #f39c12 !important; }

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
    
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random" alt="User">
        <div class="user-info">
            <p><?= htmlspecialchars(substr($_SESSION['nama'], 0, 15)) ?></p>
            <span><i class="fas fa-circle text-success" style="font-size: 10px;"></i> Online</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="header">MENU UTAMA</li>
        <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
        <li><a href="validasi.php"><i class="fas fa-check-double"></i> <span>Validasi Final</span></a></li>
        <li><a href="data_master.php"><i class="fas fa-database"></i> <span>Data Master</span></a></li>
        <li><a href="data_users.php"><i class="fas fa-users-cog"></i> <span>Manajemen User</span></a></li>
        
        <li class="header">LAPORAN</li>
        <li><a href="rekap_keuangan.php"><i class="fas fa-file-invoice-dollar"></i> <span>Rekap Keuangan</span></a></li>
        <li class="active"><a href="rekap_wilayah.php"><i class="fas fa-map-marked-alt"></i> <span>Sebaran Wilayah</span></a></li>
        
        <li class="header">LAINNYA</li>
        <li><a href="../admin/profil.php"><i class="fas fa-user-edit"></i> <span>Edit Profil</span></a></li>
        <li><a href="../acount/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
    </ul>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">Data Sebaran Wilayah</h3>
    </div>

    <!-- KARTU STATISTIK -->
    <div class="row">
        <div class="col-lg-6 col-12">
            <div class="small-box bg-aqua">
                <div class="inner">
                    <h3><?= $total_pendaftar ?></h3>
                    <p>Total Pendaftar Masuk</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="#" class="small-box-footer">Data Keseluruhan <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-6 col-12">
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h3><?= $total_kecamatan ?></h3>
                    <p>Kecamatan Terdata</p>
                </div>
                <div class="icon">
                    <i class="fas fa-map-signs"></i>
                </div>
                <a href="#" class="small-box-footer">Sebaran Area <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <!-- TABEL DATA -->
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fas fa-list-ol me-2"></i>Rekap Pendaftar per Kecamatan</h3>
        </div>
        
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Kecamatan</th>
                            <th>Kabupaten/Kota</th>
                            <th>Provinsi</th>
                            <th class="text-center">Jumlah Pendaftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rekap_wilayah)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">Belum ada data pendaftar.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no=1; foreach ($rekap_wilayah as $rw): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($rw["kecamatan"]) ?></td>
                                <td><?= htmlspecialchars($rw["kabupaten"]) ?></td>
                                <td><?= htmlspecialchars($rw["provinsi"]) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-success fs-6">
                                        <?= $rw["jumlah_pendaftar"] ?> Siswa
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="box-footer clearfix p-3 text-muted small">
            <i class="fas fa-info-circle me-1"></i> Data diurutkan berdasarkan jumlah pendaftar terbanyak.
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>