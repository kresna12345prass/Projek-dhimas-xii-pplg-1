<?php
// tentang.php (di root folder)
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tentang Kami - <?= $nama_sekolah; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="icon" type="image/png" href="img/logo SMK.png">
  
  <style>
    body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    
    /* HERO SECTION */
    .hero {
      background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('img/banner all.jpg') center/cover no-repeat;
      color: white;
      padding: 120px 0;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
      margin-bottom: 50px;
    }
    
    /* Animasi Slide Up */
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .hero h1 { opacity: 0; animation: slideInUp 0.8s ease-out 0.2s forwards; font-weight: 800; }
    .hero p { opacity: 0; animation: slideInUp 0.8s ease-out 0.4s forwards; font-size: 1.2rem; }

    /* CARD STYLING */
    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
    }
    .card-custom:hover {
        transform: translateY(-5px);
    }
    
    .profile-img {
        width: 100%;
        height: auto;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .icon-box {
        width: 60px;
        height: 60px;
        background: #e3f2fd;
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin-bottom: 20px;
        font-size: 1.5rem;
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
        <li class="nav-item"><a class="nav-link active fw-bold text-primary" href="tentang.php">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link" href="fasilitas.php">Fasilitas</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
      </ul>

     <div class="dropdown ms-3">
        <button class="btn btn-primary dropdown-toggle btn-sm px-3 rounded-pill" type="button" id="dropdownAkun" data-bs-toggle="dropdown">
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
<section class="hero text-center">
  <div class="container">
    <h1 class="display-4">Tentang Kami</h1>
    <p>Mengenal Lebih Dekat <?= $nama_sekolah; ?></p>
  </div>
</section>

<!-- PROFIL SEKOLAH -->
<section class="py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-5 mb-4 mb-md-0">
        <!-- Gambar Profil Sekolah -->
        <img src="img/logo SMK.png" class="img-fluid" alt="Logo Sekolah" style="max-height: 350px; display:block; margin:auto;">
      </div>
      <div class="col-md-7">
        <h2 class="fw-bold text-primary mb-3">Profil Sekolah</h2>
        <p class="lead text-muted">Mewujudkan Generasi Berprestasi dan Berkarakter.</p>
        <p>
            <strong><?= $nama_sekolah; ?></strong> adalah lembaga pendidikan kejuruan yang berkomitmen tinggi dalam mencetak lulusan yang kompeten, siap kerja, dan memiliki akhlak mulia. 
            Berlokasi strategis di kawasan pendidikan Cileunyi, kami menawarkan lingkungan belajar yang kondusif dengan fasilitas modern.
        </p>
        <p>
            Kami terus berinovasi dalam kurikulum dan metode pengajaran yang berbasis industri (Teaching Factory), memastikan setiap siswa mendapatkan pengalaman praktis yang relevan dengan kebutuhan dunia kerja saat ini.
        </p>
        
        <div class="row mt-4">
            <div class="col-md-6 mb-3">
                <div class="d-flex align-items-start">
                    <i class="fas fa-map-marker-alt text-danger fa-2x me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Lokasi</h6>
                        <p class="small text-muted mb-0"><?= $alamat; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="d-flex align-items-start">
                    <i class="fas fa-phone-alt text-success fa-2x me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Kontak</h6>
                        <p class="small text-muted mb-0"><?= $telepon; ?><br><?= $email; ?></p>
                    </div>
                </div>
            </div>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- VISI & MISI -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary">Visi & Misi</h2>
        <p class="text-muted">Kompas kami dalam mendidik anak bangsa.</p>
    </div>

    <div class="row g-4">
      <!-- Visi -->
      <div class="col-md-6">
        <div class="card card-custom h-100 p-4 border-0 bg-light">
            <div class="card-body text-center">
                <div class="icon-box mx-auto">
                    <i class="fas fa-eye"></i>
                </div>
                <h3 class="card-title fw-bold mb-3">Visi</h3>
                <p class="card-text fs-5 fst-italic">
                    "Menjadi SMK Unggulan yang menghasilkan lulusan berkarakter, kompeten, berwawasan lingkungan, dan berdaya saing global berlandaskan IMTAQ dan IPTEK."
                </p>
            </div>
        </div>
      </div>
      
      <!-- Misi -->
      <div class="col-md-6">
        <div class="card card-custom h-100 p-4 border-0 bg-light">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3 justify-content-center">
                    <div class="icon-box mb-0 me-3">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 class="card-title fw-bold mb-0">Misi</h3>
                </div>
                <ul class="list-unstyled mt-3">
                  <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Menyelenggarakan pendidikan yang bermutu dan relevan dengan kebutuhan industri.</li>
                  <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Membentuk karakter peserta didik yang disiplin, jujur, dan bertanggung jawab.</li>
                  <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Mengembangkan potensi peserta didik di bidang akademik dan non-akademik.</li>
                  <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Menjalin kerjasama yang harmonis dengan Dunia Usaha dan Dunia Industri (DUDI).</li>
                  <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Menciptakan lingkungan sekolah yang asri, aman, dan nyaman.</li>
                </ul>
            </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- KEPALA SEKOLAH -->
<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 text-center">
        <h2 class="text-primary fw-bold mb-4">Kepala Sekolah</h2>
        <div class="card card-custom border-0 mx-auto" style="max-width: 400px;">
          <!-- Foto Kepsek -->
          <div style="height: 300px; overflow: hidden; border-top-left-radius: 15px; border-top-right-radius: 15px;">
               <!-- Pastikan file gambar ada, atau gunakan placeholder -->
               <img src="img/DANIS.png" class="w-100 h-100" style="object-fit: cover;" alt="Kepala Sekolah" onerror="this.src='https://via.placeholder.com/400x500?text=Foto+Kepsek'">
          </div>
          <div class="card-body p-4">
            <h4 class="card-title fw-bold"><?= $kepsek; ?></h4>
            <p class="card-text text-muted">Kepala SMK Bakti Nusantara 666</p>
            <hr>
            <p class="small text-muted">
                "Pendidikan adalah senjata paling mematikan di dunia, karena dengan pendidikan, Anda dapat mengubah dunia."
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-4">
  <div class="container">
      <p class="mb-0">&copy; <?= date('Y'); ?> <?= $nama_sekolah; ?> | Maju Bersama, Hebat Semua.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>