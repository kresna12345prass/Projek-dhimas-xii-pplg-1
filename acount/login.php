<?php
// login.php (lokasi file: folder account/)
session_start();

// Panggil koneksi database
require_once "../config/koneksi.php"; 

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil dan sanitasi input
    $email = trim($_POST['username']); 
    $password = trim($_POST['password']);

    // Cari pengguna berdasarkan email
    $stmt = $conn->prepare("SELECT id, nama, password_hash, role FROM pengguna WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verifikasi Password
        if (password_verify($password, $user['password_hash'])) {
            
            // Simpan sesi login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];

            // === LOGIKA REDIRECT BERDASARKAN ROLE ===
            switch ($user['role']) {
                case 'admin': header("Location: ../admin/index.php"); break;
                case 'keuangan': header("Location: ../keuangan/pembayaran.php"); break;
                case 'verifikator_adm': header("Location: ../panitia/verifikasi.php"); break;
                case 'kepsek': header("Location: ../kepala_sekolah/kepsek.php"); break;
                case 'pendaftar': header("Location: ../index.php"); break;
            }
            exit;
            
        } else {
            $error = "Password yang Anda masukkan salah.";
        }
    } else {
        $error = "Email tidak terdaftar.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PPDB SMK Bakti Nusantara 666</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">
    
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fff;
            overflow-x: hidden; /* Mencegah scroll horizontal saat animasi */
        }

        .login-container {
            height: 100vh;
            width: 100%;
            overflow: hidden;
        }

        /* --- DEFINISI KEYFRAMES ANIMASI --- */
        
        /* 1. Meluncur dari Kiri */
        @keyframes slideInLeft {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        /* 2. Meluncur dari Kanan */
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        /* 3. Muncul dari Bawah (Fade Up) */
        @keyframes fadeInUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* 4. Mengapung (Floating) */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        /* --- BAGIAN KIRI (BIRU) --- */
        .left-side {
            background: linear-gradient(135deg, #2537ce, #141e8c);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden; /* Agar shape tidak keluar area */
            
            /* Terapkan Animasi */
            animation: slideInLeft 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        /* Hiasan Background Bergerak */
        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        .shape-1 { width: 150px; height: 150px; top: -20px; left: -20px; animation-delay: 0s; }
        .shape-2 { width: 100px; height: 100px; bottom: 50px; right: 30px; animation-delay: 3s; }
        .shape-3 { width: 60px; height: 60px; top: 40%; right: 20%; animation-delay: 1.5s; }

        .content-wrapper {
            position: relative; 
            z-index: 2; /* Agar teks di atas shape */
        }

        .brand-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            color: #fff;
            animation: float 4s ease-in-out infinite; /* Ikon ikut mengapung */
        }

        .welcome-text h1 {
            font-weight: 800;
            font-size: 3rem;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .welcome-text p {
            font-size: 1.1rem;
            opacity: 0.8;
            line-height: 1.6;
            max-width: 85%;
        }

        .copyright {
            position: absolute;
            bottom: 30px;
            font-size: 0.85rem;
            opacity: 0.6;
            z-index: 2;
        }

        /* --- BAGIAN KANAN (PUTIH) --- */
        .right-side {
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            
            /* Terapkan Animasi */
            animation: slideInRight 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        .form-wrapper {
            width: 100%;
            max-width: 400px;
        }

        /* --- STAGGERED ANIMATION (URUTAN MUNCUL) --- */
        .animate-up {
            opacity: 0; /* Mulai tersembunyi */
            animation: fadeInUp 0.8s ease-out forwards;
        }
        .delay-1 { animation-delay: 0.4s; } /* Logo */
        .delay-2 { animation-delay: 0.6s; } /* Judul */
        .delay-3 { animation-delay: 0.8s; } /* Form Input */
        .delay-4 { animation-delay: 1.0s; } /* Tombol */

        .top-brand {
            font-weight: bold;
            font-size: 1.2rem;
            margin-bottom: 3rem;
            display: block;
            color: #000;
            text-decoration: none;
        }

        .form-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
        }

        .sub-title {
            color: #6c757d;
            margin-bottom: 2rem;
            font-size: 0.95rem;
        }

        .sub-title a {
            color: #2537ce;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        .sub-title a:hover { color: #141e8c; }

        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #e1e5eb;
            background-color: #fcfcfc;
            margin-bottom: 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #2537ce;
            box-shadow: 0 0 0 4px rgba(37, 55, 206, 0.1);
            background-color: #fff;
            transform: translateY(-2px); /* Efek naik sedikit saat diklik */
        }

        .btn-login {
            background-color: #000;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            background-color: #333;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* Efek klik tombol */
        .btn-login:active {
            transform: scale(0.98);
        }

        .btn-google {
            background-color: #fff;
            border: 1px solid #ddd;
            color: #333;
            padding: 10px;
            border-radius: 8px;
            width: 100%;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 15px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-google:hover {
            background-color: #f8f9fa;
            color: #333;
            border-color: #ccc;
        }

        .forgot-pass {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        
        .forgot-pass:hover {
            color: #2537ce;
            text-decoration: underline;
        }

        /* Responsif */
        @media (max-width: 991px) {
            .left-side {
                display: none; /* Sembunyikan bagian biru di HP */
            }
            .right-side {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0 login-container">
        
        <!-- BAGIAN KIRI (GAMBAR/GRADASI) -->
        <div class="col-lg-6 left-side">
            <!-- Dekorasi Shape Bergerak -->
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>

            <div class="content-wrapper">
                <div class="brand-icon">
                    <i class="fas fa-school"></i> <!-- Ikon Sekolah -->
                </div>
                <div class="welcome-text">
                    <h1>Selamat Datang<br>Di SPMB SMK BN 666! <i class="fas fa-hand-sparkles text-warning"></i></h1>
                    <p>
                        Sistem Penerimaan Peserta Didik Baru yang modern, cepat, dan transparan. 
                        Kelola pendaftaran Anda dengan mudah melalui platform digital kami.
                    </p>
                </div>
            </div>
            <div class="copyright">
                © 2025 SMK Bakti Nusantara 666. All rights reserved.
            </div>
        </div>

        <!-- BAGIAN KANAN (FORM) -->
        <div class="col-lg-6 right-side">
            <div class="form-wrapper">
                <!-- Logo Sekolah (Animasi Delay 1) -->
                <div class="animate-up delay-1">
                    <a href="../index.php" class="top-brand">
                        <img src="../img/logo SMK.png" width="30" class="me-2"> SMK Bakti Nusantara 666
                    </a>
                </div>

                <!-- Judul & Subjudul (Animasi Delay 2) -->
                <div class="animate-up delay-2">
                    <h2 class="form-title">Welcome Back!</h2>
                    <p class="sub-title">
                        Belum punya akun? 
                        <a href="register.php">Buat akun baru sekarang</a>
                        <br>Hanya butuh waktu kurang dari satu menit.
                    </p>
                </div>

                <!-- Notifikasi Error -->
                <?php if ($error): ?>
                    <div class="alert alert-danger py-2 small border-0 shadow-sm animate-up delay-2">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                    </div>
                <?php endif; ?>

                <!-- FORM INPUT (Animasi Delay 3) -->
                <form method="POST" action="" class="animate-up delay-3">
                    <div class="form-group">
                        <input type="email" name="username" class="form-control" placeholder="name@example.com" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="password" name="password" class="form-control" placeholder="Password (min. 8 characters)" required>
                    </div>

                    <button type="submit" name="login" class="btn btn-login">Login Now</button>
                </form>

                    <a href="#" class="forgot-pass">Forgot password?</a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>