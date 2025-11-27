<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'keuangan') { header("Location: ../acount/login.php"); exit; }
require "../config/koneksi.php";

$rekap = $conn->query("SELECT pds.nama, pb.jumlah, pb.tanggal_bayar FROM pembayaran pb 
                       JOIN pendaftar p ON pb.pendaftar_id = p.id 
                       JOIN pendaftar_data_siswa pds ON p.id = pds.pendaftar_id 
                       WHERE pb.status = 'DITERIMA'")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #ecf0f5; margin: 0; }
        /* Sidebar Style (Copy dari atas) */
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
        
        /* PRINT Style */
        .kop-surat, .tanda-tangan { display: none; }
        @media print {
            .sidebar, .btn-print, .page-header { display: none !important; }
            .main-content { margin: 0 !important; padding: 0 !important; }
            .box { border: none !important; box-shadow: none !important; }
            .kop-surat { display: flex; justify-content: center; text-align: center; border-bottom: 3px double black; margin-bottom: 20px; padding-bottom: 10px; }
            .kop-surat img { width: 80px; margin-right: 20px; }
            .tanda-tangan { display: block; margin-top: 50px; text-align: right; }
        }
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
    <div class="kop-surat">
        <img src="../img/logo SMK.png">
        <div>
            <h3 class="fw-bold m-0">SMK BAKTI NUSANTARA 666</h3>
            <p class="m-0">Laporan Pemasukan Keuangan PPDB</p>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4 page-header">
        <h3 class="fw-bold m-0">Laporan Keuangan</h3>
        <button onclick="window.print()" class="btn btn-primary btn-print"><i class="fas fa-print me-2"></i> Cetak</button>
    </div>

    <div class="card border-0 shadow-sm box">
        <table class="table table-bordered mb-0">
            <thead class="table-dark"><tr><th class="text-center">No</th><th>Nama Siswa</th><th>Tanggal Bayar</th><th>Jumlah</th></tr></thead>
            <tbody>
                <?php $no=1; $tot=0; foreach($rekap as $r): $tot+=$r['jumlah']; ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r['nama']) ?></td>
                    <td><?= date('d/m/Y', strtotime($r['tanggal_bayar'])) ?></td>
                    <td class="fw-bold">Rp <?= number_format($r['jumlah'],0,',','.') ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="table-secondary fw-bold"><td colspan="3" class="text-end">TOTAL</td><td>Rp <?= number_format($tot,0,',','.') ?></td></tr>
            </tbody>
        </table>
    </div>

    <div class="tanda-tangan">
        <div style="float: right; width: 200px; text-align: center;">
            <p>Bandung, <?= date('d F Y') ?></p>
            <p>Staf Keuangan,</p>
            <br><br><br>
            <p class="fw-bold text-decoration-underline"><?= $_SESSION['nama'] ?></p>
        </div>
    </div>
</div>

</body>
</html>