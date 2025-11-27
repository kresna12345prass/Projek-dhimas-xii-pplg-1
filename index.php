<?php
// index.php (di root folder)
session_start(); 
require_once "config/koneksi.php"; // Koneksi database

// Data Statis (Nantinya bisa diambil dari database tabel 'settings' atau 'profil_sekolah')
$nama_sekolah = "SMK Bakti Nusantara 666";
$alamat       = "Jl. Percobaan No. 65, Cileunyi, Bandung, Jawa Barat 40622";
$email        = "info@smkbn666.sch.id";
$telepon      = "08987889110";
$kepsek       = "Deni Danis Suara, ST., M.Kom";

// Logika untuk menentukan status login dan URL dashboard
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

// === DATA DINAMIS DARI DATABASE (CONTOH) ===
// 1. Ambil Jumlah Pendaftar Total
$query_total = $conn->query("SELECT COUNT(id) as total FROM pendaftar");
$total_siswa = $query_total->fetch_assoc()['total'] ?? 0;

// 2. Ambil Nama Gelombang Aktif
$query_gel = $conn->query("SELECT nama FROM gelombang WHERE aktif = 1 LIMIT 1");
$gelombang_aktif = ($query_gel->num_rows > 0) ? $query_gel->fetch_assoc()['nama'] : "Pendaftaran Tutup";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda - SPMB SMK Bakti Nusantara 666</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" type="image/png" href="img/logo SMK.png">
  
  <style>
    /* GLOBAL STYLE */
    body { 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8f9fa;
        overflow-x: hidden;
    }

    /* NAVBAR */
    .navbar { transition: all 0.3s; }
    .navbar-brand img { transition: transform 0.3s; }
    .navbar-brand:hover img { transform: rotate(10deg); }

    /* HERO SECTION */
    .hero-section {
      background: linear-gradient(rgba(0, 46, 108, 0.8), rgba(0, 98, 255, 0.6)), url('img/banner all.jpg') center/cover no-repeat fixed;
      height: 85vh;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      position: relative;
      border-bottom-left-radius: 50% 20px;
      border-bottom-right-radius: 50% 20px;
    }

    /* ANIMASI */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    .animate-up { opacity: 0; animation: fadeInUp 1s ease-out forwards; }
    .delay-1 { animation-delay: 0.2s; }
    .delay-2 { animation-delay: 0.4s; }
    .delay-3 { animation-delay: 0.6s; }

    /* CARDS */
    .info-card {
        border: none;
        border-radius: 15px;
        transition: transform 0.3s, box-shadow 0.3s;
        background: white;
        overflow: hidden;
    }
    .info-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    .icon-wrapper {
        width: 70px; height: 70px;
        background: #e3f2fd;
        color: #0d6efd;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 15px;
        transition: background 0.3s, color 0.3s;
    }
    .info-card:hover .icon-wrapper {
        background: #0d6efd; color: white;
    }

    /* STATISTIK BAR */
    .stats-bar {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        padding: 30px;
        margin-top: -80px;
        position: relative;
        z-index: 10;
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
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="ppdb.php">PPDB</a></li>
         <li class="nav-item"><a href="pembayaran.php" class="nav-link">Pembayaran</a></li>
        <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link" href="fasilitas.php">Fasilitas</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
      </ul>

      <div class="dropdown ms-3">
        <button class="btn btn-primary dropdown-toggle btn-sm px-4 rounded-pill fw-bold shadow-sm" type="button" id="dropdownAkun" data-bs-toggle="dropdown">
          <i class="fas fa-user-circle me-1"></i> <?= htmlspecialchars($display_name); ?>
        </button>
        <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
          <?php if ($is_logged_in): ?>
            <li><a class="dropdown-item fw-bold text-primary" href="<?= $dashboard_url ?>"><i class=></i>Profil</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="acount/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
          <?php else: ?>
            <li><a class="dropdown-item" href="acount/login.php"><i class="fas fa-sign-in-alt me-2"></i> Login</a></li>
            <li><a class="dropdown-item" href="acount/register.php"><i class="fas fa-user-plus me-2"></i> Daftar Akun</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</nav>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-3 animate-up delay-1 fw-bold">
                    <i class="fas fa-bullhorn me-1"></i> <?= $gelombang_aktif ?> Sedang Dibuka!
                </span>
                <h1 class="display-3 fw-bold mb-3 animate-up delay-2">Masa Depan Cerah Dimulai Di Sini</h1>
                <p class="lead mb-4 animate-up delay-3 opacity-75">
                    Bergabunglah dengan SMK Bakti Nusantara 666. Sekolah kejuruan modern dengan fasilitas lengkap dan berbasis industri.
                </p>
                <div class="animate-up delay-3">
                    <?php if(!$is_logged_in): ?>
                        <a href="acount/register.php" class="btn btn-light btn-lg fw-bold px-5 me-2 shadow rounded-pill text-primary">Daftar Akun</a>
                        <a href="acount/login.php" class="btn btn-outline-light btn-lg fw-bold px-5 rounded-pill">Masuk</a>
                    <?php else: ?>
                        <a href="ppdb.php" class="btn btn-warning btn-lg fw-bold px-5 shadow rounded-pill">Isi Formulir Sekarang</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATISTIK BAR -->
<div class="container">
    <div class="stats-bar animate-up delay-3">
        <div class="row text-center">
            <div class="col-md-4 mb-3 mb-md-0 border-end">
                <h2 class="fw-bold text-primary mb-0"><?= $total_siswa ?>+</h2>
                <p class="text-muted mb-0">Siswa Telah Mendaftar</p>
            </div>
            <div class="col-md-4 mb-3 mb-md-0 border-end">
                <h2 class="fw-bold text-success mb-0">3</h2>
                <p class="text-muted mb-0">Kompetensi Keahlian</p>
            </div>
            <div class="col-md-4">
                <h2 class="fw-bold text-warning mb-0">A</h2>
                <p class="text-muted mb-0">Terakreditasi</p>
            </div>
        </div>
    </div>
</div>

<!-- INFORMASI LAYANAN -->
<div class="container py-5 mt-4">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary">Layanan Informasi</h2>
        <p class="text-muted">Akses cepat informasi seputar PPDB</p>
    </div>

    <div class="row g-4">
        <!-- Card 1 -->
        <div class="col-md-4">
            <div class="info-card p-4 h-100 text-center">
                <div class="icon-wrapper mx-auto">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h5 class="fw-bold">Alur Pendaftaran</h5>
                <p class="text-muted small">Pahami langkah-langkah pendaftaran mulai dari pembuatan akun hingga daftar ulang.</p>
                <a href="info_ppdb.php" class="btn btn-outline-primary btn-sm rounded-pill mt-2">Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-md-4">
            <div class="info-card p-4 h-100 text-center">
                <div class="icon-wrapper mx-auto">
                    <i class="fas fa-building"></i>
                </div>
                <h5 class="fw-bold">Fasilitas Sekolah</h5>
                <p class="text-muted small">Lihat sarana dan prasarana modern yang kami sediakan untuk menunjang pembelajaran.</p>
                <a href="fasilitas.php" class="btn btn-outline-primary btn-sm rounded-pill mt-2">Lihat Galeri <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-4">
            <div class="info-card p-4 h-100 text-center">
                <div class="icon-wrapper mx-auto">
                    <i class="fas fa-headset"></i>
                </div>
                <h5 class="fw-bold">Pusat Bantuan</h5>
                <p class="text-muted small">Mengalami kendala saat mendaftar? Hubungi panitia kami untuk bantuan.</p>
                <a href="kontak.php" class="btn btn-outline-primary btn-sm rounded-pill mt-2">Hubungi Kami <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-4 mt-5">
  <div class="container">
      <p class="mb-0 small">&copy; <?= date('Y'); ?> SMK Bakti Nusantara 666 | Development by Tim IT</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>