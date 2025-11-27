<?php
session_start();

// === AUTH GUARD ===
// Cek apakah user sudah login dan rolenya 'kepsek'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kepsek') {
    header("Location: ../acount/login.php");
    exit;
}
// ==================

// Panggil koneksi database
require "../config/koneksi.php";

// === PENGAMBILAN DATA DINAMIS (LOGIKA KEPSEK) ===

// 1. Kartu: Total Siswa Diterima (LULUS)
$query_lulus = $conn->query("SELECT COUNT(id) AS total FROM pendaftar WHERE status = 'LULUS'");
$total_diterima = $query_lulus->fetch_assoc()['total'] ?? 0;

// 2. Kartu: Total Pembayaran (DITERIMA)
$query_payment = $conn->query("SELECT SUM(jumlah) AS total FROM pembayaran WHERE status = 'DITERIMA'");
$total_pembayaran = $query_payment->fetch_assoc()['total'] ?? 0;

// 3. Kartu: Total Asal Sekolah Terdata
$query_asal_sekolah = $conn->query("SELECT COUNT(DISTINCT nama_sekolah) AS total 
                                   FROM pendaftar_asal_sekolah 
                                   WHERE nama_sekolah IS NOT NULL AND nama_sekolah != ''");
$asal_sekolah_total = $query_asal_sekolah->fetch_assoc()['total'] ?? 0;

// 4. Data Grafik Pembayaran (dikelompokkan per bulan)
$query_grafik = $conn->query("
    SELECT 
        DATE_FORMAT(tanggal_bayar, '%Y-%m') AS bulan_tahun, 
        SUM(jumlah) AS total_bulanan
    FROM pembayaran
    WHERE status = 'DITERIMA' AND tanggal_bayar IS NOT NULL
    GROUP BY bulan_tahun
    ORDER BY bulan_tahun ASC
    LIMIT 12
");

$grafik_label = [];
$grafik_data = [];
while ($row = $query_grafik->fetch_assoc()) {
    $grafik_label[] = date("M Y", strtotime($row['bulan_tahun'] . "-01"));
    $grafik_data[] = (int)$row['total_bulanan'];
}
$json_grafik_label = json_encode($grafik_label);
$json_grafik_data = json_encode($grafik_data);

// 5. Data Tabel Rekap Asal Sekolah (Top 5)
$query_tabel_asal = $conn->query("
    SELECT 
        pas.nama_sekolah, 
        COUNT(p.id) AS jumlah
    FROM pendaftar p
    JOIN pendaftar_asal_sekolah pas ON p.id = pas.pendaftar_id
    WHERE pas.nama_sekolah IS NOT NULL AND pas.nama_sekolah != ''
    GROUP BY pas.nama_sekolah
    ORDER BY jumlah DESC
    LIMIT 5
");
$asal_sekolah_data = $query_tabel_asal->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kepala Sekolah - PPDB</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" type="image/png" href="../img/logo SMK.png">

    <style>
        /* --- STYLE IDENTIK DENGAN ADMIN --- */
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
            background-color: #222d32; /* Warna gelap sama dengan admin */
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

        /* --- TABLE & CHART CARD --- */
        .box {
            position: relative; border-radius: 3px; background: #ffffff;
            border-top: 3px solid #d2d6de; margin-bottom: 20px; width: 100%;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        .box.box-info { border-top-color: #00c0ef; }
        .box.box-warning { border-top-color: #f39c12; }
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

<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-user-tie me-2"></i> KEPSEK PANEL
    </div>
    
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random" alt="User Image">
        <div class="user-info">
            <p><?= htmlspecialchars(substr($_SESSION['nama'], 0, 15)) ?></p>
            <span><i class="fas fa-circle"></i> Online</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="header">MENU UTAMA</li>
        <li class="active"><a href="kepsek.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
        <li><a href="siswa_diterima.php"><i class="fas fa-user-graduate"></i> <span>Siswa Diterima</span></a></li>
        
        <li class="header">LAPORAN</li>
        <li><a href="rekap_pembayaran.php"><i class="fas fa-chart-line"></i> <span>Rekap Pembayaran</span></a></li>
        <li><a href="rekap_asal.php"><i class="fas fa-school"></i> <span>Asal Sekolah</span></a></li>
        
        <li class="header">LAINNYA</li>
        <li><a href="../kepala_sekolah/profil.php"><i class="fas fa-user-edit"></i> <span>Edit Profil</span></a></li>
        <li><a href="../acount/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
    </ul>
</div>

<div class="main-content">
    
    <div class="page-header">
        <div class="page-title">Dashboard Kepala Sekolah</div>
    </div>

    <div class="row">
        <div class="col-lg-4 col-12">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3><?= $total_diterima ?></h3>
                    <p>Total Siswa Diterima</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <a href="siswa_diterima.php" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="small-box bg-red">
                <div class="inner">
                    <h3>Rp <?= number_format($total_pembayaran/1000000, 1) ?> JT</h3>
                    <p>Total Dana Masuk</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <a href="rekap_pembayaran.php" class="small-box-footer">Rekapitulasi <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="small-box bg-purple">
                <div class="inner">
                    <h3><?= $asal_sekolah_total ?></h3>
                    <p>Asal Sekolah Terdata</p>
                </div>
                <div class="icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <a href="rekap_asal.php" class="small-box-footer">Lihat Sebaran <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="row">
        
        <div class="col-md-8">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Grafik Pembayaran Masuk</h3>
                </div>
                <div class="box-body">
                    <canvas id="grafikPembayaran" height="120"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title">Top 5 Asal Sekolah</h3>
                </div>
                <div class="box-body p-0">
                    <table class="table table-striped">
                        <tbody>
                            <?php if (empty($asal_sekolah_data)): ?>
                                <tr><td class="p-3 text-center">Belum ada data.</td></tr>
                            <?php else: ?>
                                <?php foreach($asal_sekolah_data as $index => $asal): ?>
                                <tr>
                                    <td class="ps-3"><?= htmlspecialchars($asal['nama_sekolah']) ?></td>
                                    <td class="text-end pe-3"><span class="badge bg-secondary"><?= $asal['jumlah'] ?> Siswa</span></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="box-footer text-center p-2 bg-light border-top">
                    <a href="rekap_asal.php" class="small-box-footer text-secondary">Lihat Semua <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const ctx = document.getElementById('grafikPembayaran').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= $json_grafik_label ?>,
            datasets: [{
                label: 'Total Pembayaran (Rp)',
                data: <?= $json_grafik_data ?>,
                backgroundColor: 'rgba(60, 141, 188, 0.7)', // Warna biru admin
                borderColor: 'rgba(60, 141, 188, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false // Sembunyikan legend agar lebih bersih
                }
            }
        }
    });
</script>

</body>
</html>