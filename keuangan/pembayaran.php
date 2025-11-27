<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'keuangan') {
    header("Location: ../acount/login.php");
    exit;
}
require "../config/koneksi.php";

// Statistik
$total_masuk = $conn->query("SELECT SUM(jumlah) AS total FROM pembayaran WHERE status = 'DITERIMA'")->fetch_assoc()['total'] ?? 0;
$count_pending = $conn->query("SELECT COUNT(id) AS total FROM pembayaran WHERE status = 'PENDING'")->fetch_assoc()['total'];
$count_sukses = $conn->query("SELECT COUNT(id) AS total FROM pembayaran WHERE status = 'DITERIMA'")->fetch_assoc()['total'];

// Grafik (7 Hari Terakhir)
$grafik = $conn->query("SELECT DATE(tanggal_bayar) as tgl, SUM(jumlah) as total FROM pembayaran WHERE status='DITERIMA' AND tanggal_bayar >= CURDATE() - INTERVAL 7 DAY GROUP BY tgl");
$label = []; $data = [];
while($g = $grafik->fetch_assoc()){ $label[] = date('d M', strtotime($g['tgl'])); $data[] = $g['total']; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Keuangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" type="image/png" href="../img/logo SMK.png">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #ecf0f5; margin: 0; }
        .sidebar { width: 250px; height: 100vh; background: #004d40; position: fixed; top: 0; left: 0; z-index: 1000; }
        .sidebar-header { background: #00332a; padding: 15px; color: white; text-align: center; font-weight: bold; }
        .user-panel { padding: 20px; background: #00332a; color: white; display: flex; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .user-panel img { width: 45px; height: 45px; border-radius: 50%; margin-right: 15px; border: 2px solid #80cbc4; }
        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li a { color: #b2dfdb; display: block; padding: 12px 15px; text-decoration: none; border-left: 3px solid transparent; transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { background: #00695c; color: white; border-left-color: #ffca28; }
        
        .main-content { margin-left: 250px; padding: 25px; }
        .small-box { border-radius: 2px; position: relative; display: block; margin-bottom: 20px; box-shadow: 0 1px 1px rgba(0,0,0,0.1); color: #fff; overflow: hidden; }
        .small-box > .inner { padding: 20px; }
        .small-box h3 { font-size: 30px; font-weight: bold; margin: 0 0 10px 0; }
        .small-box .icon { position: absolute; top: -10px; right: 10px; z-index: 0; font-size: 80px; color: rgba(0,0,0,0.15); }
        .bg-green { background-color: #00a65a !important; }
        .bg-yellow { background-color: #f39c12 !important; }
        .bg-blue { background-color: #00c0ef !important; }
        
        .box { background: white; border-top: 3px solid #004d40; border-radius: 3px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px;}
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header"><i class="fas fa-school me-2"></i> KEUANGAN</div>
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random&color=fff">
        <div><p class="m-0 fw-bold"><?= substr($_SESSION['nama'],0,15) ?></p><small class="text-success"><i class="fas fa-circle"></i> Online</small></div>
    </div>
    <ul class="sidebar-menu">
        <li><a href="pembayaran.php"><i class=""></i> Dashboard</a></li>
        <li><a href="verifikasi.php"><i class=""></i> Verifikasi Bayar</a></li>
        <li><a href="data.php"><i class=""></i> Data Transaksi</a></li>
        <li><a href="rekap.php"><i class=""></i> Laporan</a></li>
        <li><a href="profil.php"><i class=""></i> Profil</a></li>
        <li><a href="../acount/logout.php" class="text-warning"><i class=""></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <h3 class="fw-bold mb-4">Dashboard Keuangan</h3>
    <div class="row">
        <div class="col-lg-4">
            <div class="small-box bg-green">
                <div class="inner"><h3>Rp <?= number_format($total_masuk,0,',','.') ?></h3><p>Total Pemasukan</p></div>
                <div class="icon"><i class="fas fa-wallet"></i></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="small-box bg-yellow">
                <div class="inner"><h3><?= $count_pending ?></h3><p>Menunggu Verifikasi</p></div>
                <div class="icon"><i class="fas fa-hourglass-half"></i></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="small-box bg-blue">
                <div class="inner"><h3><?= $count_sukses ?></h3><p>Transaksi Berhasil</p></div>
                <div class="icon"><i class="fas fa-receipt"></i></div>
            </div>
        </div>
    </div>

    <div class="box">
        <h5 class="fw-bold mb-3"><i class="fas fa-chart-line me-2"></i> Grafik Pemasukan (7 Hari Terakhir)</h5>
        <canvas id="grafikUang" height="80"></canvas>
    </div>
</div>

<script>
new Chart(document.getElementById('grafikUang'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($label) ?>,
        datasets: [{
            label: 'Pemasukan (Rp)',
            data: <?= json_encode($data) ?>,
            backgroundColor: 'rgba(0, 166, 90, 0.6)',
            borderColor: '#00a65a',
            borderWidth: 1
        }]
    }
});
</script>
</body>
</html>