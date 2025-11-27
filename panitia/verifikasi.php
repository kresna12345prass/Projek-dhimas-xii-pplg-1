<?php
session_start();

// === AUTH GUARD ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'verifikator_adm') {
    header("Location: ../acount/login.php");
    exit;
}
require "../config/koneksi.php";

// === LOGIKA DATA (TETAP SAMA) ===
// Data Statistik
$total_pendaftar = $conn->query("SELECT COUNT(id) AS total FROM pendaftar")->fetch_assoc()['total'];
$total_terverifikasi = $conn->query("SELECT COUNT(id) AS total FROM pendaftar WHERE status IN ('ADM_PASS', 'ADM_REJECT')")->fetch_assoc()['total'];
$total_pending = $conn->query("SELECT COUNT(id) AS total FROM pendaftar WHERE status = 'SUBMIT'")->fetch_assoc()['total'];

// Data Grafik
$query_grafik = $conn->query("SELECT DATE(tanggal_daftar) AS tgl, COUNT(id) AS jumlah FROM pendaftar WHERE tanggal_daftar >= CURDATE() - INTERVAL 7 DAY GROUP BY DATE(tanggal_daftar)");
$grafik_label = []; $grafik_data = [];
while ($row = $query_grafik->fetch_assoc()) {
    $grafik_label[] = date("d M", strtotime($row['tgl']));
    $grafik_data[] = (int)$row['jumlah'];
}
$json_grafik_label = json_encode($grafik_label);
$json_grafik_data = json_encode($grafik_data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Panitia - PPDB</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" type="image/png" href="../img/logo SMK.png">

    <style>
        /* --- STYLE DASAR --- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ecf0f5;
            margin: 0;
            overflow-x: hidden;
        }

        /* --- SIDEBAR STYLE (WARNA PANITIA: INDIGO) --- */
        .sidebar {
            width: 250px; height: 100vh;
            background-color: #283593; /* Warna Khas Panitia */
            position: fixed; top: 0; left: 0; z-index: 1000;
            transition: all 0.3s;
        }
        .sidebar-header {
            background-color: #1a237e; /* Header Sidebar Lebih Gelap */
            padding: 15px; color: white;
            text-align: center; font-weight: bold; font-size: 1.2rem;
        }
        .user-panel {
            padding: 20px; background-color: #1a237e; color: white;
            display: flex; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .user-panel img { width: 45px; height: 45px; border-radius: 50%; margin-right: 15px; border: 2px solid #9fa8da; }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #c5cae9; }
        
        /* MENU STYLE */
        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li { border-left: 3px solid transparent; }
        .sidebar-menu li.header {
            color: #c5cae9; background: #1a237e; padding: 10px 25px 10px 15px;
            font-size: 12px; text-transform: uppercase;
        }
        .sidebar-menu li a {
            color: #c5cae9; text-decoration: none; display: block; padding: 12px 15px;
            font-size: 0.95rem; border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .sidebar-menu li a:hover, .sidebar-menu li.active a {
            background-color: #303f9f; color: white; border-left-color: #ffca28; /* Aksen Kuning */
        }
        .sidebar-menu i { width: 25px; }

        /* --- CONTENT STYLE --- */
        .main-content { margin-left: 250px; padding: 20px; transition: all 0.3s; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .page-title { font-size: 1.5rem; font-weight: 600; color: #333; }

        /* TILES (SMALL BOX) */
        .small-box {
            border-radius: 2px; position: relative; display: block; margin-bottom: 20px;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1); color: white; overflow: hidden;
        }
        .small-box .inner { padding: 15px; }
        .small-box h3 { font-size: 38px; font-weight: bold; margin: 0 0 10px 0; white-space: nowrap; }
        .small-box p { font-size: 15px; margin: 0; }
        .small-box .icon {
            position: absolute; top: -10px; right: 10px; z-index: 0;
            font-size: 90px; color: rgba(0,0,0,0.15); transition: all 0.3s linear;
        }
        .small-box:hover .icon { font-size: 95px; transform: scale(1.1); }
        .small-box-footer {
            position: relative; text-align: center; padding: 3px 0;
            color: rgba(255,255,255,0.8); display: block; z-index: 10;
            background: rgba(0,0,0,0.1); text-decoration: none;
        }
        .small-box-footer:hover { color: white; background: rgba(0,0,0,0.15); }

        /* WARNA TILES KHUSUS PANITIA */
        .bg-primary-custom { background-color: #3f51b5 !important; } /* Indigo Muda */
        .bg-success { background-color: #00a65a !important; }
        .bg-warning { background-color: #ffca28 !important; color: #333 !important; }

        /* BOX STYLE */
        .box {
            position: relative; border-radius: 3px; background: #ffffff;
            border-top: 3px solid #283593; /* Border Atas Warna Panitia */
            margin-bottom: 20px; width: 100%;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        .box-header { color: #444; display: block; padding: 10px; position: relative; border-bottom: 1px solid #f4f4f4; }
        .box-title { font-size: 18px; margin: 0; font-weight: 600; }
        .box-body { padding: 20px; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-250px); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-school me-2"></i> PANITIA PPDB
    </div>
    
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random&color=fff" alt="User Image">
        <div class="user-info">
            <p><?= htmlspecialchars(substr($_SESSION['nama'], 0, 15)) ?></p>
            <span><i class="fas fa-circle text-success"></i> Online</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="header">MENU UTAMA</li>
        <li class="active"><a href="verifikasi.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
        <li><a href="verifikasi_panitia.php"><i class="fas fa-clipboard-check"></i> <span>Verifikasi Berkas</span></a></li>
        <li><a href="list_pendaftaran.php"><i class="fas fa-list"></i> <span>List Pendaftar</span></a></li>
        
        <li class="header">LAINNYA</li>
        <li><a href="profil.php"><i class="fas fa-user-cog"></i> <span>Pengaturan Akun</span></a></li>
        <li><a href="../acount/logout.php" class="text-warning"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
    </ul>
</div>

<div class="main-content">
    
    <div class="page-header">
        <div class="page-title">Dashboard Panitia</div>
    </div>

    <div class="row">
        <div class="col-lg-4 col-12">
            <div class="small-box bg-primary-custom">
                <div class="inner">
                    <h3><?= $total_pendaftar ?></h3>
                    <p>Total Pendaftar</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="list_pendaftaran.php" class="small-box-footer">Lihat Semua <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3><?= $total_terverifikasi ?></h3>
                    <p>Sudah Diverifikasi</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <a href="list_pendaftaran.php" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3><?= $total_pending ?></h3>
                    <p>Menunggu Verifikasi</p>
                </div>
                <div class="icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <a href="verifikasi_panitia.php" class="small-box-footer" style="color: #333 !important;">Proses Sekarang <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fas fa-chart-line me-2"></i> Grafik Pendaftaran (7 Hari Terakhir)</h3>
                </div>
                <div class="box-body">
                    <div style="height: 300px;">
                        <canvas id="grafikPendaftar"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const ctx = document.getElementById('grafikPendaftar');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= $json_grafik_label ?>,
            datasets: [{
                label: 'Jumlah Pendaftar',
                data: <?= $json_grafik_data ?>,
                // Warna Chart disesuaikan dengan Tema Panitia (Indigo)
                borderColor: '#283593', 
                backgroundColor: 'rgba(40, 53, 147, 0.1)', 
                pointBackgroundColor: '#283593',
                borderWidth: 2, 
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>

</body>
</html>