<?php
session_start();
require_once "../config/koneksi.php";

$pesan = "";

// Cek apakah ada data registrasi di session, jika tidak, tendang ke register.php
if (!isset($_SESSION['reg_data']) || !isset($_SESSION['reg_otp'])) {
    header("Location: acount/register.php");
    exit;
}

// SIMULASI PENGIRIMAN OTP: Tampilkan OTP di layar
$otp_simulasi = $_SESSION['reg_otp'];
$email_tujuan = $_SESSION['reg_email'];

// Proses jika form verifikasi di-submit
if (isset($_POST['verifikasi'])) {
    $user_otp = trim($_POST['otp']);

    // Cocokkan OTP
    if ($user_otp == $_SESSION['reg_otp']) {
        // === OTP BENAR ===
        
        // 1. Ambil data dari session
        $data = $_SESSION['reg_data'];
        
        // 2. Hash password
        $hashed = password_hash($data['password'], PASSWORD_DEFAULT);

        // 3. Masukkan ke database
        $stmt_insert = $conn->prepare("INSERT INTO pengguna (nama, email, password_hash, role) 
                                       VALUES (?, ?, ?, ?)");
        $stmt_insert->bind_param("ssss", $data['nama'], $data['email'], $hashed, $data['role']);
        
        if ($stmt_insert->execute()) {
            // 4. Hapus data session
            unset($_SESSION['reg_data']);
            unset($_SESSION['reg_otp']);
            unset($_SESSION['reg_email']);
            
            // 5. Arahkan ke login dengan pesan sukses
            header("Location: login.php?register=success");
            exit;
        } else {
            $pesan = "<div class='alert alert-danger'>Gagal mendaftar: ". $conn->error . "</div>";
        }
        $stmt_insert->close();

    } else {
        // === OTP SALAH ===
        $pesan = "<div class='alert alert-danger'>Kode OTP salah! Silakan coba lagi.</div>";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Verifikasi OTP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="icon" type="image/png" href="../img/logo SMK.png">
<style>
body {
    background: linear-gradient(135deg, #0062ff, #002e6c);
    height: 100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.card {
    width: 420px;
    border-radius: 15px;
    padding: 25px;
}
</style>
</head>
<body>

<div class="card shadow-lg">
    <h3 class="text-center mb-3">Verifikasi Akun Anda</h3>
    
    <div class="alert alert-info">
        <p class="mb-0">Kami telah mengirimkan OTP ke <strong><?= htmlspecialchars($email_tujuan) ?></strong>.</p>
        <hr>
        <p class="mb-0 text-center">
            (Simulasi: Kode OTP Anda adalah <strong><?= $otp_simulasi ?></strong>)
        </p>
    </div>

    <?= $pesan ?>

    <form method="POST">
        <label class="form-label">Masukkan 6 Digit Kode OTP</label>
        <input type="text" name="otp" required class="form-control mb-3" maxlength="6" 
               pattern="\d{6}" title="Harus 6 digit angka"
               inputmode="numeric">

        <button type="submit" name="verifikasi" class="btn btn-success w-100">Verifikasi dan Buat Akun</button>

        <p class="text-center mt-3">
            <a href="register.php" class="text-muted">Kembali ke Pendaftaran</a>
        </p>
    </form>
</div>

</body>
</html>