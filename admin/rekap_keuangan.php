<?php
session_start();

// === AUTH GUARD ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../acount/login.php");
    exit;
}

require "../config/koneksi.php";

// === PENGAMBILAN DATA ===

// 1. Total Pembayaran Diterima
$query_total = $conn->query("SELECT SUM(jumlah) AS total FROM pembayaran WHERE status = 'DITERIMA'");
$total_pembayaran_diterima = $query_total->fetch_assoc()['total'] ?? 0;

// 2. Jumlah Transaksi Diterima
$query_count = $conn->query("SELECT COUNT(id) AS total FROM pembayaran WHERE status = 'DITERIMA'");
$count_transaksi = $query_count->fetch_assoc()['total'] ?? 0;

// 3. Tabel Riwayat Pembayaran
$query_list = $conn->query("
    SELECT 
        pds.nama,
        pb.tanggal_bayar,
        pb.metode,
        pb.jumlah,
        pb.status
    FROM pembayaran pb
    JOIN pendaftar p ON pb.pendaftar_id = p.id
    JOIN pendaftar_data_siswa pds ON p.id = pds.pendaftar_id
    ORDER BY pb.tanggal_bayar DESC
");
$rekap_pembayaran = $query_list->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Keuangan - Admin PPDB</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">

    <style>
        /* === STYLE DARI ADMIN/INDEX.PHP (AGAR KONSISTEN) === */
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
        .user-panel img {
            width: 45px; height: 45px; border-radius: 50%; margin-right: 15px; border: 2px solid #3c8dbc;
        }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #b8c7ce; }
        
        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li.header {
            color: #4b646f; background: #1a2226; padding: 10px 25px 10px 15px;
            font-size: 12px; text-transform: uppercase;
        }
        .sidebar-menu li a {
            color: #b8c7ce; text-decoration: none; display: block; padding: 12px 15px;
            font-size: 0.95rem; border-bottom: 1px solid rgba(255,255,255,0.02); transition: 0.3s;
        }
        .sidebar-menu li a:hover, .sidebar-menu li.active a {
            background-color: #1e282c; color: white; border-left-color: #3c8dbc;
        }
        .sidebar-menu i { width: 25px; text-align: center; }

        /* MAIN CONTENT */
        .main-content { margin-left: 250px; padding: 25px; transition: all 0.3s; }

        .page-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 20px;
        }
        .page-title { font-size: 1.5rem; font-weight: 600; color: #333; }

        /* BOX STYLE (KOTAK PUTIH) */
        .box {
            position: relative; border-radius: 3px; background: #ffffff;
            border-top: 3px solid #d2d6de; margin-bottom: 20px; width: 100%;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        .box.box-success { border-top-color: #00a65a; }
        .box.box-primary { border-top-color: #3c8dbc; }
        
        .box-header {
            color: #444; display: block; padding: 15px; position: relative;
            border-bottom: 1px solid #f4f4f4; display: flex; justify-content: space-between; align-items: center;
        }
        .box-title { font-size: 18px; margin: 0; font-weight: 600; }
        .box-body { padding: 0; }
        .box-footer { border-top: 1px solid #f4f4f4; padding: 10px; background-color: #ffffff; }

        /* SMALL BOX (KOTAK WARNA STATISTIK) */
        .small-box {
            border-radius: 2px; position: relative; display: block; margin-bottom: 20px;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1); color: #fff; overflow: hidden;
        }
        .small-box > .inner { padding: 20px; }
        .small-box h3 { font-size: 38px; font-weight: bold; margin: 0 0 10px 0; white-space: nowrap; }
        .small-box p { font-size: 15px; margin: 0; }
        .small-box .icon {
            position: absolute; top: -10px; right: 10px; z-index: 0; font-size: 90px; color: rgba(0,0,0,0.15);
        }
        .bg-green { background-color: #00a65a !important; }
        .bg-yellow { background-color: #f39c12 !important; }

        /* === STYLE KHUSUS CETAK (PRINT) === */
        .kop-surat, .tanda-tangan { display: none; }
        
        @media print {
            .sidebar, .btn-print, .page-header button, .breadcrumb, .main-footer { display: none !important; }
            .main-content { margin: 0 !important; padding: 0 !important; width: 100%; }
            body { background: white; font-size: 12pt; }
            .box { border: none !important; box-shadow: none !important; }
            
            /* Tampilkan Kop Surat & TTD */
            .kop-surat { 
                display: flex; align-items: center; justify-content: center; 
                border-bottom: 3px double black; padding-bottom: 15px; margin-bottom: 20px; 
            }
            .kop-text { text-align: center; }
            .kop-text h2 { margin: 0; font-weight: bold; font-size: 20px; text-transform: uppercase; }
            .kop-text p { margin: 0; font-size: 12px; }
            
            .tanda-tangan { display: block; margin-top: 50px; }
            
            /* Sembunyikan statistik warna saat print agar hemat tinta */
            .row-stat { display: none; } 
        }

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
        <li class="active"><a href="rekap_keuangan.php"><i class="fas fa-file-invoice-dollar"></i> <span>Rekap Keuangan</span></a></li>
        <li><a href="rekap_wilayah.php"><i class="fas fa-map-marked-alt"></i> <span>Sebaran Wilayah</span></a></li>
        
        <li class="header">LAINNYA</li>
        <li><a href="../admin/profil.php"><i class="fas fa-user-edit"></i> <span>Edit Profil</span></a></li>
        <li><a href="../acount/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
    </ul>
</div>

<div class="main-content">
    
    <div class="kop-surat">
        <img src="../img/logo SMK.png" width="80" style="margin-right: 20px;">
        <div class="kop-text">
            <h2>SMK Bakti Nusantara 666</h2>
            <p>Jl. Percobaan No. 65, Cileunyi, Bandung, Jawa Barat 40622</p>
            <p>Telp: 08987889110 | Email: info@smkbn666.sch.id</p>
        </div>
    </div>

    <div class="page-header">
        <div>
            <div class="page-title">Rekapitulasi Keuangan</div>

        </div>
        <button onclick="window.print()" class="btn btn-primary btn-print shadow-sm">
            <i class="fas fa-print me-2"></i> Cetak Laporan
        </button>
    </div>

    <div class="row row-stat">
        <div class="col-lg-6 col-12">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3>Rp <?= number_format($total_pembayaran_diterima, 0, ',', '.') ?></h3>
                    <p>Total Dana Masuk</p>
                </div>
                <div class="icon">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-12">
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h3><?= $count_transaksi ?></h3>
                    <p>Jumlah Transaksi Berhasil</p>
                </div>
                <div class="icon">
                    <i class="fas fa-receipt"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fas fa-list-alt me-2"></i>Rincian Transaksi Masuk</h3>
        </div>
        
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="50">No</th>
                            <th>Nama Siswa</th>
                            <th>Tanggal Bayar</th>
                            <th>Metode</th>
                            <th>Nominal</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rekap_pembayaran)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada data transaksi pembayaran.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no=1; foreach ($rekap_pembayaran as $rp): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($rp["nama"]) ?></td>
                                <td>
                                    <?php 
                                        if ($rp["tanggal_bayar"]) {
                                            echo '<i class="far fa-clock me-1 text-muted"></i> ' . date("d M Y", strtotime($rp["tanggal_bayar"]));
                                        } else { echo "-"; }
                                    ?>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($rp["metode"]) ?></span></td>
                                <td class="fw-bold text-success">Rp <?= number_format($rp["jumlah"], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <span class="badge bg-success"><i class="fas fa-check"></i> Lunas</span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <tr class="fw-bold table-secondary">
                                <td colspan="4" class="text-end">TOTAL PEMASUKAN</td>
                                <td colspan="2">Rp <?= number_format($total_pembayaran_diterima, 0, ',', '.') ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="box-footer text-muted small">
            <i class="fas fa-info-circle me-1"></i> Data yang ditampilkan hanya transaksi yang berstatus <b>DITERIMA</b>.
        </div>
    </div>

    <div class="tanda-tangan">
        <div class="row">
            <div class="col-4 offset-8 text-center">
                <p>Bandung, <?= date('d F Y') ?></p>
                <p>Kepala Tata Usaha,</p>
                <br><br><br>
                <p class="fw-bold border-bottom d-inline-block pb-1">Administrator Keuangan</p>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>