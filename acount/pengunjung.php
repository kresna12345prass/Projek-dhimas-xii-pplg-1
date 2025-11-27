<?php
session_start();

// Jika pengunjung klik tombol lanjut, arahkan ke halaman info pendaftaran
if (isset($_POST['lanjut'])) {
    $_SESSION['pengunjung'] = true;
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Pengunjung - PPDB SMK Bakti Nusantara 666</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
 <link rel="icon" type="image/png" href="../img/logo SMK.png">
<style>
    body {
        background: linear-gradient(to right, #0066ff, #00c2ff);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-box {
        background: white;
        padding: 35px;
        width: 420px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .logo {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #007bff;
    }
</style>
</head>
<body>

<div class="login-box text-center">
    
    <img src="../img/logo SMK.png" class="logo mb-3" alt="Logo Sekolah">

    <h4 class="fw-bold text-primary">Selamat Datang di PPDB</h4>
    <p class="text-muted">SMK Bakti Nusantara 666</p>

    <hr>

    <p class="mb-4">
        Jika Anda adalah <b>Pengunjung Publik</b>, Anda hanya dapat melihat 
        <strong>Informasi Pendaftaran</strong>, <strong>Profil Sekolah</strong>, 
        <strong>Fasilitas</strong>, dan <strong>Kontak Kami</strong>.
    </p>

    <form method="POST">
        <button type="submit" name="lanjut" class="btn btn-primary w-100 mb-3">
            Masuk sebagai Pengunjung
        </button>
    </form>

    <a href="login.php" class="btn btn-outline-secondary w-100">
         Masuk sebagai Admin / Siswa / Keuangan / Panitia
    </a>

</div>

</body>
</html>