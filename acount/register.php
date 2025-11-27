<?php 
session_start();
require_once "../config/koneksi.php";

$pesan = "";

if (isset($_POST['daftar'])) {
    // 1. Ambil Input
    $nama     = htmlspecialchars(trim($_POST['nama']));
    $email    = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];
    $role     = $_POST['role']; // Ambil Role dari Pilihan User

    // 2. Cek Email apakah sudah ada?
    $stmt_cek = $conn->prepare("SELECT id FROM pengguna WHERE email = ? LIMIT 1");
    $stmt_cek->bind_param("s", $email);
    $stmt_cek->execute();
    $stmt_cek->store_result();

    if ($stmt_cek->num_rows > 0) {
        $pesan = "<div class='alert alert-danger border-0 shadow-sm mb-4'>
                    <i class='fas fa-exclamation-circle me-2'></i> Email sudah terdaftar! Silakan Login.
                  </div>";
    } else {
        // 3. Hash Password
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        
        // 4. Simpan ke Database sesuai Role yang dipilih
        // Default aktif = 1 (Langsung bisa login)
        $stmt_insert = $conn->prepare("INSERT INTO pengguna (nama, email, password_hash, role, aktif) VALUES (?, ?, ?, ?, 1)");
        $stmt_insert->bind_param("ssss", $nama, $email, $hashed, $role);

        if ($stmt_insert->execute()) {
            // Sukses
            echo "<script>
                    alert('Akun Berhasil Dibuat! Silakan login sebagai " . strtoupper($role) . ".');
                    window.location='login.php';
                  </script>";
            exit;
        } else {
            $pesan = "<div class='alert alert-danger'>Gagal mendaftar: " . $conn->error . "</div>";
        }
        $stmt_insert->close();
    }
    $stmt_cek->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun Sistem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">
    
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); /* Warna biru profesional */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .register-card {
            background: white;
            width: 100%;
            max-width: 450px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
            padding: 40px 35px;
        }
        .brand-logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
            margin-bottom: 15px;
        }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 12px 15px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            font-size: 14px;
        }
        .form-control:focus, .form-select:focus {
            background-color: white;
            box-shadow: 0 0 0 3px rgba(30, 60, 114, 0.15);
            border-color: #1e3c72;
        }
        .btn-daftar {
            border-radius: 8px;
            padding: 12px;
            font-weight: 700;
            width: 100%;
            background: #1e3c72;
            border: none;
            transition: 0.3s;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-daftar:hover {
            background: #2a5298;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 60, 114, 0.3);
        }
    </style>
</head>
<body>

<div class="register-card">
    <div class="text-center">
        <img src="../img/logo SMK.png" alt="Logo" class="brand-logo">
        <h4 class="fw-bold mb-1">Buat Akun Baru</h4>
        <p class="text-muted small mb-4">Silakan pilih peran Anda dalam sistem.</p>
    </div>

    <?= $pesan ?>

    <form method="POST">
        
        <div class="mb-3">
            <label class="form-label fw-bold small text-secondary">Nama Lengkap</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-user text-muted"></i></span>
                <input type="text" name="nama" class="form-control border-start-0" placeholder="Nama User" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold small text-secondary">Email</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                <input type="email" name="email" class="form-control border-start-0" placeholder="email@sekolah.id" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold small text-secondary">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                <input type="password" name="password" class="form-control border-start-0" placeholder="Buat password" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold small text-secondary">Daftar Sebagai</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-user-tag text-muted"></i></span>
                <select name="role" class="form-select border-start-0" required>
                    <option value="" selected disabled>-- Pilih Role --</option>
                    <option value="pendaftar">Calon Siswa (Pendaftar)</option>
                    <option value="admin">Administrator (Admin)</option>
                    <option value="verifikator_adm">Panitia (Verifikator)</option>
                    <option value="keuangan">Staf Keuangan</option>
                    <option value="kepsek">Kepala Sekolah</option>
                </select>
            </div>
            <div class="form-text text-primary small fst-italic">
                *Pilih sesuai halaman yang ingin Anda akses.
            </div>
        </div>

        <button type="submit" name="daftar" class="btn btn-primary btn-daftar">
            Daftar Akun
        </button>

        <div class="text-center mt-4 small">
            <span class="text-muted">Sudah punya akun?</span> 
            <a href="login.php" class="text-decoration-none fw-bold text-primary">Login disini</a>
        </div>
    </form>
</div>

</body>
</html>