<?php
// kontak.php (di root folder)
session_start();
require_once "config/koneksi.php"; // Koneksi database

$nama_sekolah = "SMK Bakti Nusantara 666";
$alamat = "Jl. Percobaan No. 65, Cileunyi, Bandung";
$email_sekolah = "info@smkbn666.sch.id";
$telp = "08987889110";

$pesan = "";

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

// LOGIKA KIRIM PESAN
if (isset($_POST['kirim'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $subjek = htmlspecialchars($_POST['subjek']);
    $isi = htmlspecialchars($_POST['isi']);
    
    // Disini Anda bisa menambahkan query INSERT ke database jika ada tabel 'pesan_kontak'
    // Contoh: $conn->query("INSERT INTO pesan_kontak (nama, email, subjek, isi) VALUES ('$nama', '$email', '$subjek', '$isi')");

    // Simulasi Berhasil
    $pesan = "<div class='alert alert-success alert-dismissible fade show shadow-sm border-0'>
                <i class='fas fa-check-circle me-2'></i> <strong>Terima Kasih!</strong> Pesan Anda telah kami terima. Kami akan segera menghubungi Anda.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak Kami - <?= $nama_sekolah; ?></title>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" type="image/png" href="img/logo SMK.png">
  
  <style>
    body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    
    /* HERO SECTION */
    .hero {
      background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('img/Lab Gambar.jpg') center/cover no-repeat;
      color: white;
      padding: 100px 0;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
      margin-bottom: 50px;
    }
    
    /* Animasi Slide Up */
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .hero h1 { opacity: 0; animation: slideInUp 0.8s ease-out 0.2s forwards; font-weight: 800; }
    .hero p { opacity: 0; animation: slideInUp 0.8s ease-out 0.4s forwards; font-size: 1.2rem; }

    /* CONTACT INFO CARDS */
    .contact-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
        height: 100%;
        background: white;
    }
    .contact-card:hover { transform: translateY(-5px); }
    
    .icon-circle {
        width: 60px; height: 60px;
        background-color: #e3f2fd;
        color: #0d6efd;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 15px;
        font-size: 1.5rem;
    }

    /* FORM STYLING */
    .form-control {
        padding: 12px 15px;
        border-radius: 8px;
        border: 1px solid #dee2e6;
    }
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
    }
    .btn-kirim {
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 8px;
        background: #0d6efd;
        border: none;
        transition: all 0.3s;
    }
    .btn-kirim:hover {
        background: #0b5ed7;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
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
        <li class="nav-item"><a href="fasilitas.php" class="nav-link">Fasilitas</a></li>
        <li class="nav-item"><a href="kontak.php" class="nav-link active fw-bold text-primary">Kontak</a></li>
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
    <h1 class="display-4">Hubungi Kami</h1>
    <p class="lead">Kami siap membantu menjawab pertanyaan Anda seputar PPDB.</p>
  </div>
</section>

<!-- INFO KONTAK -->
<section class="container mb-5">
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="contact-card p-4">
                <div class="icon-circle"><i class="fas fa-map-marker-alt"></i></div>
                <h5 class="fw-bold">Alamat</h5>
                <p class="text-muted small mb-0"><?= $alamat; ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="contact-card p-4">
                <div class="icon-circle"><i class="fas fa-phone-alt"></i></div>
                <h5 class="fw-bold">Telepon</h5>
                <p class="text-muted small mb-0"><?= $telp; ?></p>
                <p class="text-muted small mb-0">Senin - Jumat, 08:00 - 16:00</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="contact-card p-4">
                <div class="icon-circle"><i class="fas fa-envelope"></i></div>
                <h5 class="fw-bold">Email</h5>
                <p class="text-muted small mb-0"><?= $email_sekolah; ?></p>
                <p class="text-muted small mb-0">Respon dalam 24 Jam</p>
            </div>
        </div>
    </div>
</section>

<!-- FORM & MAP -->
<section class="container py-5">
  <div class="row g-5">
      
      <!-- Form Pesan -->
      <div class="col-lg-6">
        <h3 class="fw-bold text-primary mb-4">Kirim Pesan</h3>
        <p class="text-muted mb-4">Ada pertanyaan atau kendala? Isi formulir di bawah ini.</p>
        
        <?= $pesan; ?>

        <form method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-bold">Nama Lengkap</label>
              <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold">Email</label>
              <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-bold">Subjek</label>
              <input type="text" name="subjek" class="form-control" placeholder="Judul Pesan" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-bold">Pesan</label>
              <textarea name="isi" rows="5" class="form-control" placeholder="Tulis pesan Anda di sini..." required></textarea>
            </div>
            <div class="col-12 mt-4">
              <button type="submit" name="kirim" class="btn btn-primary btn-kirim w-100 text-white">
                <i class="fas fa-paper-plane me-2"></i> Kirim Pesan Sekarang
              </button>
            </div>
          </div>
        </form>
      </div>

      <!-- Google Maps -->
      <div class="col-lg-6">
        <h3 class="fw-bold text-primary mb-4">Lokasi Sekolah</h3>
        <div class="ratio ratio-4x3 shadow-sm rounded overflow-hidden">
           <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.5744934336744!2d107.7377290741069!3d-6.94134766794896!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68c3407e51c4a3%3A0x3e434e3f31a8c4b3!2sSMK%20Bakti%20Nusantara%20666!5e0!3m2!1sen!2sid!4v1763449622182!5m2!1sen!2sid" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>

  </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-4 mt-5">
  <p class="mb-0">&copy; <?= date('Y'); ?> <?= $nama_sekolah; ?> | Semua Hak Dilindungi.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>