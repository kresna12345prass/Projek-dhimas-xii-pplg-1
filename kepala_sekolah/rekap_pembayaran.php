<?php
session_start();

// === AUTH GUARD ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kepsek') {
    header("Location: ../acount/login.php");
    exit;
}

require "../config/koneksi.php";

// === PENGAMBILAN DATA LAPORAN ===
$query_rekap = $conn->query("
    SELECT DATE_FORMAT(tanggal_bayar, '%M %Y') AS bulan, 
           SUM(jumlah) AS total_jumlah, 
           COUNT(id) AS jumlah_transaksi
    FROM pembayaran 
    WHERE status = 'DITERIMA' AND tanggal_bayar IS NOT NULL
    GROUP BY DATE_FORMAT(tanggal_bayar, '%Y-%m') 
    ORDER BY DATE_FORMAT(tanggal_bayar, '%Y-%m') ASC
");

$rekap_pembayaran = [];
if ($query_rekap) {
    $rekap_pembayaran = $query_rekap->fetch_all(MYSQLI_ASSOC);
}

// Data untuk Grafik
$grafik_bulan = []; 
$grafik_total = [];

foreach ($rekap_pembayaran as $r) {
    // Translate bulan ke Indonesia (Opsional/Sederhana)
    $grafik_bulan[] = $r['bulan']; 
    $grafik_total[] = (int)$r['total_jumlah'];
}

$json_grafik_bulan = json_encode($grafik_bulan);
$json_grafik_total = json_encode($grafik_total);

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - Kepsek Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" type="image/png" href="../img/logo SMK.png">

    <style>
        /* --- STYLE UTAMA (TAMPILAN LAYAR) --- */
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

        /* BOX STYLE */
        .box {
            position: relative; border-radius: 3px; background: #ffffff;
            border-top: 3px solid #d2d6de; margin-bottom: 20px; width: 100%;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        .box.box-primary { border-top-color: #3c8dbc; }
        .box-header { color: #444; display: block; padding: 10px; position: relative; border-bottom: 1px solid #f4f4f4; }
        .box-title { font-size: 18px; margin: 0; font-weight: 600; }
        .box-body { padding: 20px; }

        /* KOP SURAT (Hidden on Screen) */
        .kop-surat, .signature-section { display: none; }

        /* --- STYLE KHUSUS CETAK (PRINT) --- */
        @media print {
            /* Sembunyikan elemen admin */
            .sidebar, .page-header button, .no-print, .main-content > .page-header { display: none !important; }
            
            /* Reset Layout */
            body, .main-content { margin: 0 !important; padding: 0 !important; background: white !important; width: 100%; }
            .box { box-shadow: none !important; border: none !important; }
            
            /* Tampilkan Kop Surat */
            .kop-surat { 
                display: flex !important; align-items: center; justify-content: center; 
                border-bottom: 3px double black; padding-bottom: 15px; margin-bottom: 20px; 
            }
            .kop-text { text-align: center; }
            .kop-text h2 { margin: 0; font-weight: bold; font-size: 24px; text-transform: uppercase; color: black; }
            .kop-text p { margin: 0; font-size: 14px; color: black; }

            /* Tampilkan Tanda Tangan */
            .signature-section { display: block !important; margin-top: 50px; }

            /* Perbaiki warna grafik/tabel saat print */
            table { border-collapse: collapse !important; width: 100%; }
            th, td { border: 1px solid black !important; color: black !important; }
            .badge { border: 1px solid #000; color: #000; }
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-250px); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar no-print">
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
        <li class="active"><a href="rekap_pembayaran.php"><i class="fas fa-chart-line"></i> <span>Rekap Pembayaran</span></a></li>
        <li><a href="rekap_asal.php"><i class="fas fa-school"></i> <span>Asal Sekolah</span></a></li>
        
        <li class="header">LAINNYA</li>
        <li><a href="../kepala_sekolah/profil.php"><i class="fas fa-user-edit"></i> <span>Edit Profil</span></a></li>
        <li><a href="../acount/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
    </ul>
</div>

<div class="main-content">
    
    <div class="kop-surat">
        <img src="../img/logo SMK.png" width="80" style="margin-right: 20px;" alt="Logo">
        <div class="kop-text">
            <h2>SMK Bakti Nusantara 666</h2>
            <p>Jl. Percobaan No. 65, Cileunyi, Bandung, Jawa Barat 40622</p>
            <p>Telp: 08987889110 | Email: info@smkbn666.sch.id</p>
        </div>
    </div>

    <div class="page-header">
        <div class="page-title">Laporan Keuangan</div>
        <button onclick="window.print()" class="btn btn-primary btn-sm no-print">
            <i class="fas fa-print me-2"></i> Cetak Laporan
        </button>
    </div>

    <div class="row no-print">
        <div class="col-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Grafik Tren Pembayaran</h3>
                </div>
                <div class="box-body">
                    <div style="height: 250px;">
                        <canvas id="grafikPembayaran"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="box box-primary" style="border-top-color: #222d32;">
                <div class="box-header with-border no-print">
                    <h3 class="box-title">Rincian Pembayaran Bulanan</h3>
                </div>
                <div class="box-body">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th style="width: 5%">No</th>
                                <th>Bulan & Tahun</th>
                                <th>Jumlah Transaksi</th>
                                <th>Total Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($rekap_pembayaran)): ?>
                                <tr><td colspan="4" class="text-center">Belum ada data pembayaran.</td></tr>
                            <?php else: ?>
                                <?php $no=1; foreach($rekap_pembayaran as $r): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($r['bulan']) ?></td>
                                    <td class="text-center"><?= $r['jumlah_transaksi'] ?> Transaksi</td>
                                    <td class="text-end fw-bold">Rp <?= number_format($r['total_jumlah'], 0, ",", ".") ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr class="table-secondary fw-bold">
                                    <td colspan="3" class="text-end">TOTAL PEMASUKAN</td>
                                    <td class="text-end">Rp <?= number_format(array_sum($grafik_total), 0, ",", ".") ?></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <div class="signature-section">
                        <div class="row">
                            <div class="col-4 offset-8 text-center">
                                <p>Bandung, <?= date('d F Y') ?></p>
                                <p>Kepala Sekolah,</p>
                                <br><br><br>
                                <p class="fw-bold text-decoration-underline">Deni Danis Suara, ST., M.Kom</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const ctx = document.getElementById('grafikPembayaran');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= $json_grafik_bulan ?>,
            datasets: [{
                label: 'Total Pemasukan (Rp)',
                data: <?= $json_grafik_total ?>,
                borderColor: '#3c8dbc',       // Warna Biru Admin
                backgroundColor: 'rgba(60, 141, 188, 0.2)',
                pointBackgroundColor: '#3c8dbc',
                borderWidth: 2,
                fill: true,
                tension: 0.3 // Membuat garis sedikit melengkung (smooth)
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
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
                legend: { display: false } // Hilangkan legend di atas grafik agar bersih
            }
        }
    });
</script>

</body>
</html>