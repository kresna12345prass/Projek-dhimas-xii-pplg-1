<?php 
// info_ppdb.php
session_start(); 
require_once "config/koneksi.php"; 

$nama_sekolah = "SMK Bakti Nusantara 666";
$tahun_ajaran = "2025/2026";

// === 1. LOGIKA NAVBAR ===
$is_logged_in = isset($_SESSION['user_id']); 
$display_name = $is_logged_in ? $_SESSION['nama'] : 'Akun';

$dashboard_url = '';
if ($is_logged_in) {
    switch ($_SESSION['role']) {
        case 'admin': $dashboard_url = 'admin/index.php'; break;
        case 'verifikator_adm': $dashboard_url = 'panitia/verifikasi.php'; break;
        case 'keuangan': $dashboard_url = 'keuangan/pembayaran.php'; break;
        case 'kepsek': $dashboard_url = 'kepala_sekolah/kepsek.php'; break;
        case 'pendaftar':
        default: $dashboard_url = 'acount/profil.php'; break;
    }
}

// === 2. AMBIL DATA GELOMBANG AKTIF ===
$query_gelombang = $conn->query("SELECT * FROM gelombang WHERE aktif = 1 LIMIT 1");
$gelombang = $query_gelombang->fetch_assoc();

// Default data jika tidak ada gelombang aktif
$nama_gelombang = $gelombang['nama'] ?? "Belum Dibuka";
$tgl_mulai      = $gelombang ? date("d M Y", strtotime($gelombang['tgl_mulai'])) : "-";
$tgl_selesai    = $gelombang ? date("d M Y", strtotime($gelombang['tgl_selesai'])) : "-";
$biaya_daftar   = $gelombang ? "Rp " . number_format($gelombang['biaya_daftar'], 0, ',', '.') : "-";

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Info PPDB - <?= $nama_sekolah ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" type="image/png" href="img/logo SMK.png">
  
  <style>
    body { 
        background-color: #f8f9fa; 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    /* HERO SECTION */
    .hero-section {
      position: relative; 
      height: 60vh; 
      background: linear-gradient(rgba(0, 46, 108, 0.7), rgba(0, 98, 255, 0.5)), url('img/banner all.jpg') center/cover no-repeat fixed;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
      border-bottom-left-radius: 50% 20px;
      border-bottom-right-radius: 50% 20px;
    }

    /* ANIMASI */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-up { opacity: 0; animation: fadeInUp 0.8s ease-out forwards; }
    .delay-1 { animation-delay: 0.2s; }
    .delay-2 { animation-delay: 0.4s; }
    .delay-3 { animation-delay: 0.6s; }

    /* INFO CARDS */
    .info-box {
        background: white;
        border-radius: 12px;
        padding: 30px;
        height: 100%;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: transform 0.3s;
        border-top: 4px solid transparent;
    }
    .info-box:hover { transform: translateY(-5px); }
    
    .box-syarat { border-top-color: #0d6efd; }
    .box-jadwal { border-top-color: #198754; }
    .box-biaya { border-top-color: #dc3545; }
    .box-kontak { border-top-color: #0dcaf0; }

    .icon-circle {
        width: 60px; height: 60px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 20px;
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="index.php">
     <img src="img/logo SMK.png" alt="Logo" width="40" height="40" class="me-2"><?= $nama_sekolah; ?>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
        <li class="nav-item"><a href="ppdb.php" class="nav-link">PPDB</a></li>
         <li class="nav-item"><a href="pembayaran.php" class="nav-link">Pembayaran</a></li>
        <li class="nav-item"><a href="tentang.php" class="nav-link">Tentang Kami</a></li>
        <li class="nav-item"><a href="fasilitas.php" class="nav-link">Fasilitas</a></li>
        <li class="nav-item"><a href="kontak.php" class="nav-link">Kontak</a></li>
      </ul>

     <div class="dropdown ms-3">
        <button class="btn btn-primary dropdown-toggle btn-sm px-3 rounded-pill fw-bold shadow-sm" type="button" id="dropdownAkun" data-bs-toggle="dropdown">
          <i class="fas fa-user-circle me-1"></i> <?= $display_name; ?>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow">
            <?php if ($is_logged_in): ?>
                <li><a class="dropdown-item fw-bold text-primary" href="<?= $dashboard_url; ?>"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="acount/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
            <?php else: ?>
                <li><a class="dropdown-item" href="acount/login.php"><i class="fas fa-sign-in-alt me-2"></i> Login</a></li>
                <li><a class="dropdown-item" href="acount/register.php"><i class="fas fa-user-plus me-2"></i> Daftar</a></li>
            <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero-section">
  <div class="container animate-up">
    <h1 class="display-4 fw-bold mb-3">Informasi PPDB</h1>
    <p class="lead fs-4">Penerimaan Peserta Didik Baru Tahun Ajaran <?= $tahun_ajaran ?></p>
    <div class="mt-4">
        <?php if (!$is_logged_in || $_SESSION['role'] == 'pendaftar'): ?>
            <a href="ppdb.php" class="btn btn-warning btn-lg fw-bold px-5 shadow rounded-pill text-dark">Daftar Sekarang</a>
        <?php endif; ?>
    </div>
  </div>
</section>

<!-- KONTEN UTAMA -->
<div class="container py-5" style="margin-top: -50px;">
    <div class="row g-4">
        
        <!-- 1. SYARAT -->
        <div class="col-md-6 col-lg-3 animate-up delay-1">
            <div class="info-box box-syarat text-center">
                <div class="icon-circle bg-primary text-white mx-auto">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h5 class="fw-bold">Persyaratan</h5>
                <ul class="text-start small text-muted mt-3 ps-3">
                    <li>Ijazah / SKL Asli & Fotokopi.</li>
                    <li>Kartu Keluarga (KK) & Akta Kelahiran.</li>
                    <li>Pas Foto 3x4 Berwarna (3 lembar).</li>
                    <li>Nilai Rapor Semester 1–5.</li>
                    <li>Surat Keterangan Sehat.</li>
                </ul>
            </div>
        </div>

        <!-- 2. JADWAL -->
        <div class="col-md-6 col-lg-3 animate-up delay-2">
            <div class="info-box box-jadwal text-center">
                <div class="icon-circle bg-success text-white mx-auto">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h5 class="fw-bold">Jadwal <?= $nama_gelombang ?></h5>
                <div class="mt-3">
                    <p class="mb-1 small text-muted">Mulai Pendaftaran:</p>
                    <h6 class="fw-bold text-success"><?= $tgl_mulai ?></h6>
                    
                    <p class="mb-1 small text-muted mt-3">Batas Akhir:</p>
                    <h6 class="fw-bold text-danger"><?= $tgl_selesai ?></h6>
                    
                    <p class="mt-3 small text-muted fst-italic">*Jadwal dapat berubah sewaktu-waktu.</p>
                </div>
            </div>
        </div>

        <!-- 3. BIAYA -->
        <div class="col-md-6 col-lg-3 animate-up delay-3">
            <div class="info-box box-biaya text-center">
                <div class="icon-circle bg-danger text-white mx-auto">
                    <i class="fas fa-wallet"></i>
                </div>
                <h5 class="fw-bold">Biaya Pendaftaran</h5>
                <div class="mt-3">
                    <h3 class="fw-bold text-primary"><?= $biaya_daftar ?></h3>
                    <p class="small text-muted">Pembayaran dapat dilakukan melalui Transfer Bank atau QRIS Sekolah.</p>
                    <a href="pembayaran.php" class="btn btn-outline-danger btn-sm rounded-pill mt-2">Lihat Cara Bayar</a>
                </div>
            </div>
        </div>

        <!-- 4. KONTAK -->
        <div class="col-md-6 col-lg-3 animate-up delay-3">
            <div class="info-box box-kontak text-center">
                <div class="icon-circle bg-info text-white mx-auto">
                    <i class="fas fa-headset"></i>
                </div>
                <h5 class="fw-bold">Butuh Bantuan?</h5>
                <div class="mt-3 text-start small text-muted">
                    <p class="mb-2"><i class="fas fa-phone me-2 text-success"></i> 0812-3456-7890</p>
                    <p class="mb-2"><i class="fab fa-whatsapp me-2 text-success"></i> 0812-3456-7890</p>
                    <p class="mb-2"><i class="fas fa-envelope me-2 text-warning"></i> ppdb@smkbn666.sch.id</p>
                    <div class="text-center mt-3">
                        <a href="kontak.php" class="btn btn-outline-info btn-sm rounded-pill">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-4 mt-5">
  <div class="container">
      <p class="mb-0 small">&copy; <?= date('Y'); ?> SMK Bakti Nusantara 666 | Maju Bersama Hebat Semua</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>