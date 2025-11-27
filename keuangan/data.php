<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'keuangan') { header("Location: ../acount/login.php"); exit; }
require "../config/koneksi.php";

$data = $conn->query("SELECT pb.*, pds.nama, pds.nisn FROM pembayaran pb 
                      JOIN pendaftar p ON pb.pendaftar_id = p.id 
                      JOIN pendaftar_data_siswa pds ON p.id = pds.pendaftar_id 
                      ORDER BY pb.created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #ecf0f5; margin: 0; }
        .sidebar { width: 250px; height: 100vh; background: #004d40; position: fixed; top: 0; left: 0; z-index: 1000; }
        .sidebar-header { background: #00332a; padding: 15px; color: white; text-align: center; font-weight: bold; font-size: 1.2rem; }
        .user-panel { padding: 20px; background: #00332a; color: white; display: flex; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .user-panel img { width: 45px; height: 45px; border-radius: 50%; margin-right: 15px; border: 2px solid #80cbc4; }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #b2dfdb; }
        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li a { color: #b2dfdb; display: block; padding: 12px 15px; text-decoration: none; border-left: 3px solid transparent; transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { background: #00695c; color: white; border-left-color: #ffca28; }
        .main-content { margin-left: 250px; padding: 25px; transition: 0.3s; }
        .box { background: white; border-top: 3px solid #004d40; border-radius: 3px; box-shadow: 0 1px 1px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .box-header { padding: 15px; border-bottom: 1px solid #f4f4f4; display: flex; justify-content: space-between; align-items: center; }
        .search-box input { border-radius: 20px; padding: 5px 15px; border: 1px solid #ccc; width: 250px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header"><i class="fas fa-school me-2"></i> KEUANGAN</div>
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random&color=fff" alt="User">
        <div class="user-info"><p><?= substr($_SESSION['nama'],0,15) ?></p><span><i class="fas fa-circle text-success"></i> Online</span></div>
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
    <h3 class="fw-bold mb-4">Semua Data Transaksi</h3>
    
    <div class="box">
        <div class="box-header">
            <h5 class="m-0 fw-bold"><i class="fas fa-database me-2"></i> Database Pembayaran</h5>
            <div class="search-box"><input type="text" id="search" placeholder="Cari Siswa..."></div>
        </div>
        <div class="box-body p-0">
            <table class="table table-striped table-hover mb-0 align-middle" id="tabel">
                <thead class="table-light">
                    <tr><th class="ps-4">Nama Siswa</th><th>NISN</th><th>Tanggal</th><th>Jumlah</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach($data as $d): ?>
                    <tr>
                        <td class="ps-4 fw-bold"><?= htmlspecialchars($d['nama']) ?></td>
                        <td><?= htmlspecialchars($d['nisn']) ?></td>
                        <td><?= date('d/m/Y', strtotime($d['created_at'])) ?></td>
                        <td>Rp <?= number_format($d['jumlah'],0,',','.') ?></td>
                        <td>
                            <?php 
                                if($d['status']=='DITERIMA') echo '<span class="badge bg-success">Lunas</span>';
                                elseif($d['status']=='PENDING') echo '<span class="badge bg-warning text-dark">Pending</span>';
                                else echo '<span class="badge bg-danger">Ditolak</span>';
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('search').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tabel tbody tr');
    rows.forEach(row => { row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none'; });
});
</script>
</body>
</html>