<?php
session_start();

// Inisialisasi akun default jika belum ada
if (!isset($_SESSION['akun'])) {
  $_SESSION['akun'] = [
    'nama' => 'Admin Utama',
    'email' => 'admin@smkbn666.sch.id',
    'username' => 'admin666',
    'password' => '12345',
    'role' => 'Admin',
    'foto' => 'assets/img/default-user.png'
  ];
}

$pesan = "";

// Proses jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  // Upload foto jika ada
  if (!empty($_FILES['foto']['name'])) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    $targetFile = $targetDir . basename($_FILES['foto']['name']);
    move_uploaded_file($_FILES['foto']['tmp_name'], $targetFile);
    $_SESSION['akun']['foto'] = $targetFile;
  }

  // Simpan perubahan akun
  $_SESSION['akun']['nama'] = htmlspecialchars($_POST['nama']);
  $_SESSION['akun']['email'] = htmlspecialchars($_POST['email']);
  $_SESSION['akun']['username'] = htmlspecialchars($_POST['username']);
  $_SESSION['akun']['role'] = htmlspecialchars($_POST['role']);

  if (!empty($_POST['password'])) {
    $_SESSION['akun']['password'] = htmlspecialchars($_POST['password']);
  }

  $pesan = "<div class='alert alert-success mt-3'>✅ Perubahan akun berhasil disimpan!</div>";
}

$data = $_SESSION['akun'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengaturan Akun - <?= $data['nama'] ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="../img/logo SMK.png">
  <style>
    body { background-color: #f5f6fa; }
    .card-profile {
      background: white;
      border-radius: 15px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      padding: 30px;
      margin-top: 40px;
    }
    .profile-img {
      width: 120px; height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #007bff;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="../index.php">
      <img src="../img/logo SMK.png" width="35" class="me-2">
      SMK Bakti Nusantara 666
    </a>
    <div class="ms-auto">
      <a href="../index.php" class="btn btn-outline-primary btn-sm">🏠 Beranda</a>
    </div>
  </div>
</nav>

<!-- Form Pengaturan -->
<div class="container col-md-6">
  <div class="card-profile">
    <h4 class="text-center text-primary fw-bold mb-4">⚙️ Pengaturan Akun</h4>

    <div class="text-center mb-4">
      <img src="<?= $data['foto'] ?>" class="profile-img mb-2">
      <h5 class="mt-2"><?= $data['nama'] ?></h5>
      <small class="text-muted"><?= $data['role'] ?></small>
    </div>

    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="<?= $data['email'] ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" value="<?= $data['username'] ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password Baru</label>
        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
      </div>

      <div class="mb-3">
        <label class="form-label">Role / Jabatan</label>
        <select name="role" class="form-select" required>
          <option <?= $data['role']=='Admin'?'selected':'' ?>>Admin</option>
          <option <?= $data['role']=='Panitia'?'selected':'' ?>>Panitia</option>
          <option <?= $data['role']=='Keuangan'?'selected':'' ?>>Keuangan</option>
          <option <?= $data['role']=='Kepala Sekolah'?'selected':'' ?>>Kepala Sekolah</option>
          <option <?= $data['role']=='Siswa'?'selected':'' ?>>Siswa</option>
          <option <?= $data['role']=='Orang Tua'?'selected':'' ?>>Orang Tua</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Foto Profil</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
      </div>

      <button type="submit" class="btn btn-primary w-100">💾 Simpan Perubahan</button>
    </form>

    <?= $pesan ?>
  </div>
</div>

<footer class="text-center mt-5 py-3 bg-primary text-white">
  <small>© 2025 SMK Bakti Nusantara 666 | Pengaturan Akun</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 