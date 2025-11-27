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

// === PENGAMBILAN DATA DINAMIS ===

// 1. Kartu: Total Siswa (Semua Pendaftar)
$query_total_siswa = $conn->query("SELECT COUNT(id) AS total FROM pendaftar");
$total_siswa = $query_total_siswa->fetch_assoc()['total'] ?? 0;

// 2. Kartu: Total Sekolah Terdata (Unik)
$query_total_sekolah = $conn->query("
    SELECT COUNT(DISTINCT nama_sekolah) AS total 
    FROM pendaftar_asal_sekolah
    WHERE nama_sekolah IS NOT NULL AND nama_sekolah != ''
");
$total_sekolah = $query_total_sekolah->fetch_assoc()['total'] ?? 0;

// 3. Data Grafik dan Tabel: Rekap per Asal Sekolah
$query_rekap = $conn->query("
    SELECT 
        pas.nama_sekolah, 
        COUNT(p.id) AS jumlah_siswa
    FROM pendaftar p
    JOIN pendaftar_asal_sekolah pas ON p.id = pas.pendaftar_id
    WHERE pas.nama_sekolah IS NOT NULL AND pas.nama_sekolah != ''
    GROUP BY pas.nama_sekolah
    ORDER BY jumlah_siswa DESC
");

$rekap_asal_sekolah = [];
if ($query_rekap) {
    $rekap_asal_sekolah = $query_rekap->fetch_all(MYSQLI_ASSOC);
}

// Siapkan data untuk Chart.js
$grafik_label = [];
$grafik_data = [];
foreach ($rekap_asal_sekolah as $r) {
    $grafik_label[] = $r['nama_sekolah'];
    $grafik_data[] = (int)$r['jumlah_siswa'];
}

$json_grafik_label = json_encode($grafik_label);
$json_grafik_data = json_encode($grafik_data);

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Asal Sekolah - Kepsek Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" type="image/png" href="../img/logo SMK.png">

    <style>
        /* --- STYLE SERAGAM ADMIN/KEPSEK --- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ecf0f5;
            margin: 0;
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px; height: 100vh; background-color: #222d32;
            position: fixed; top: 0; left: 0; z-index: 1000; transition: all 0.3s;
        }
        .sidebar-header {
            background-color: #367fa9; padding: 15px; color: white;
            text-align: center; font-weight: bold; font-size: 1.2rem;
        }
        .user-panel {
            padding: 20px; background-color: #1a2226; color: white;
            display: flex; align-items: center; border-bottom: 1px solid #4b646f;
        }
        .user-panel img { width: 45px; height: 45px; border-radius: 50%; margin-right: 15px; }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #b8c7ce; }
        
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

        /* CONTENT */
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
        .bg-aqua { background-color: #00c0ef !important; }
        .bg-green { background-color: #00a65a !important; }

        /* BOX STYLE */
        .box {
            position: relative; border-radius: 3px; background: #ffffff;
            border-top: 3px solid #d2d6de; margin-bottom: 20px; width: 100%;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        .box.box-primary { border-top-color: #3c8dbc; }
        .box.box-success { border-top-color: #00a65a; }
        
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
        <i class="fas fa-user-tie me-2"></i> KEPSEK PANEL
    </div>
    
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random" alt="User Image">
        <div class="user-info">
            <p><?= htmlspecialchars(substr($_SESSION['nama'], 0, 15)) ?></p>
            <span><i class="fas fa-circle text-success"></i> Online</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="header">MENU UTAMA</li>
        <li><a href="kepsek.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
        <li><a href="siswa_diterima.php"><i class="fas fa-user-graduate"></i> <span>Siswa Diterima</span></a></li>
        
        <li class="header">LAPORAN</li>
        <li><a href="rekap_pembayaran.php"><i class="fas fa-chart-line"></i> <span>Rekap Pembayaran</span></a></li>
        <li class="active"><a href="rekap_asal.php"><i class="fas fa-school"></i> <span>Asal Sekolah</span></a></li>
        
        <li class="header">LAINNYA</li>
        <li><a href="../kepala_sekolah/profil.php"><i class="fas fa-user-edit"></i> <span>Edit Profil</span></a></li>
        <li><a href="../acount/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
    </ul>
</div>

<div class="main-content">
    
    <div class="page-header">
        <div class="page-title">Rekapitulasi Asal Sekolah</div>
    </div>

    <div class="row">
        <div class="col-lg-6 col-12">
            <div class="small-box bg-aqua">
                <div class="inner">
                    <h3><?= $total_siswa ?></h3>
                    <p>Total Siswa Pendaftar</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 col-12">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3><?= $total_sekolah ?></h3>
                    <p>Total Sekolah Terdata</p>
                </div>
                <div class="icon">
                    <i class="fas fa-school"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Grafik Sebaran Siswa</h3>
                </div>
                <div class="box-body">
                    <div style="height: 350px;">
                        <canvas id="grafikAsalSekolah"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">Rincian Data Asal Sekolah</h3>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Asal Sekolah</th>
                                    <th>Jumlah Pendaftar</th>
                                    <th>Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($rekap_asal_sekolah)): ?>
                                    <tr><td colspan="3" class="text-center p-3">Belum ada data pendaftar.</td></tr>
                                <?php else: ?>
                                    <?php foreach($rekap_asal_sekolah as $a): 
                                        // Hitung persentase sederhana
                                        $persen = ($total_siswa > 0) ? round(($a['jumlah_siswa'] / $total_siswa) * 100, 1) : 0;
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($a['nama_sekolah']) ?></td>
                                        <td><b><?= $a['jumlah_siswa'] ?></b> Siswa</td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $persen ?>%;" aria-valuenow="<?= $persen ?>" aria-valuemin="0" aria-valuemax="100"><?= $persen ?>%</div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const ctx = document.getElementById('grafikAsalSekolah');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= $json_grafik_label ?>,
            datasets: [{
                label: 'Jumlah Siswa',
                data: <?= $json_grafik_data ?>,
                backgroundColor: 'rgba(60, 141, 188, 0.7)', // Warna Biru Admin
                borderColor: 'rgba(60, 141, 188, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1 // Angka bulat
                    }
                },
                x: {
                    ticks: {
                        autoSkip: false, // Tampilkan semua label sekolah jika memungkinkan
                        maxRotation: 45,
                        minRotation: 45
                    }
                }
            }
        }
    });
</script>

</body>
</html>