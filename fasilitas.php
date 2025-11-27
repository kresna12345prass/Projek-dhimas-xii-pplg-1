<?php 
// fasilitas.php (di root folder)
session_start();
// Koneksi database
require_once "config/koneksi.php"; 

$nama_sekolah = "SMK Bakti Nusantara 666";

// === 1. PENGAMBILAN DATA FASILITAS DARI DATABASE ===
// Mengambil semua data fasilitas yang tersimpan di tabel 'fasilitas'
// Pastikan tabel 'fasilitas' sudah dibuat dan diisi datanya!
$query_fasilitas = $conn->query("SELECT * FROM fasilitas ORDER BY id ASC");
$data_fasilitas = $query_fasilitas ? $query_fasilitas->fetch_all(MYSQLI_ASSOC) : [];


// === 2. LOGIKA NAVBAR (SAMA SEPERTI SEBELUMNYA) ===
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
  <title>Fasilitas Sekolah - <?= $nama_sekolah; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="icon" type="image/png" href="img/logo SMK.png">
  
  <style>
    body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    
    .hero {
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('img/Ruang Guru.jpg') center/cover no-repeat;
      color: white;
      padding: 100px 0;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
      overflow: hidden;
    }
    
    /* Efek Hover pada Card */
    .card-fasilitas {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        border-radius: 10px;
        overflow: hidden;
    }
    .card-fasilitas:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    .card-fasilitas img { 
        height: 220px; 
        object-fit: cover; 
        transition: transform 0.5s ease;
    }
    .card-fasilitas:hover img {
        transform: scale(1.05);
    }

    /* Animasi Slide Up */
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .hero h1 { opacity: 0; animation: slideInUp 0.8s ease-out 0.2s forwards; }
    .hero p { opacity: 0; animation: slideInUp 0.8s ease-out 0.4s forwards; }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="index.php">
     <img src="img/logo SMK.png" alt="Logo Sekolah" width="40" height="40" class="me-2"><?= $nama_sekolah; ?>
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
        <li class="nav-item"><a href="fasilitas.php" class="nav-link active fw-bold text-primary">Fasilitas</a></li>
        <li class="nav-item"><a href="kontak.php" class="nav-link">Kontak</a></li>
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
    <h1 class="display-4 fw-bold">Fasilitas Sekolah</h1>
    <p class="lead">Sarana dan prasarana terbaik untuk mendukung kegiatan belajar mengajar di <?= $nama_sekolah; ?>.</p>
  </div>
</section>

<!-- DAFTAR FASILITAS -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="text-primary fw-bold">Sarana dan Prasarana</h2>
      <p class="text-muted">Kami menyediakan berbagai fasilitas modern untuk mendukung pembelajaran berkualitas.</p>
    </div>

    <div class="row g-4">
      
      <!-- Looping Data dari Database -->
      <?php if (empty($data_fasilitas)): ?>
          <div class="col-12 text-center">
              <div class="alert alert-warning">
                  <i class="fas fa-info-circle me-2"></i> Belum ada data fasilitas yang diinputkan di database.
              </div>
          </div>
      <?php else: ?>
          <?php foreach($data_fasilitas as $f): ?>
              <div class="col-md-4">
                <div class="card card-fasilitas h-100 shadow-sm">
                  <!-- Menggunakan onerror agar jika gambar tidak ketemu, tampil placeholder -->
                  <img src="<?= htmlspecialchars($f['foto']); ?>" 
                       alt="<?= htmlspecialchars($f['nama']); ?>" 
                       class="card-img-top"
                       onerror="this.src='https://via.placeholder.com/400x250?text=No+Image'">
                  
                  <div class="card-body">
                    <h5 class="card-title text-primary fw-bold"><?= htmlspecialchars($f['nama']); ?></h5>
                    <p class="card-text text-secondary"><?= htmlspecialchars($f['deskripsi']); ?></p>
                  </div>
                </div>
              </div>
          <?php endforeach; ?>
      <?php endif; ?>

    </div>
  </div>
</section>

<!-- CTA SECTION -->
<section class="text-center py-5 bg-primary text-white">
  <div class="container">
    <h2 class="mb-3">Mari Bergabung dengan <?= $nama_sekolah; ?>!</h2>
    <p class="lead mb-4">Kami siap menyambut siswa baru dengan lingkungan belajar yang nyaman dan fasilitas modern.</p>
    <?php if (!$is_logged_in || $_SESSION['role'] == 'pendaftar'): ?>
        <a href="ppdb.php" class="btn btn-light btn-lg px-5 fw-bold shadow">Daftar Sekarang</a>
    <?php endif; ?>
  </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-4">
  <p class="mb-0">&copy; <?= date('Y'); ?> <?= $nama_sekolah; ?> | Semua Hak Dilindungi.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>