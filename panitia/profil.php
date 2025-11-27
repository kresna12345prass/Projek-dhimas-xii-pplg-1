<?php
session_start();

// === AUTH GUARD: HANYA PANITIA ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'verifikator_adm') {
    header("Location: ../acount/login.php");
    exit;
}

require "../config/koneksi.php";

$id_user = $_SESSION['user_id'];
$pesan = "";

// === 1. PROSES SIMPAN DATA ===
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama  = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $pass  = $_POST['password'];

    // Validasi input
    if (empty($nama) || empty($email)) {
        $pesan = "<div class='alert alert-danger'>Nama dan Email wajib diisi.</div>";
    } else {
        if (!empty($pass)) {
            // Update dengan password baru
            $hashed = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE pengguna SET nama=?, email=?, password_hash=? WHERE id=?");
            $stmt->bind_param("sssi", $nama, $email, $hashed, $id_user);
        } else {
            // Update tanpa ubah password
            $stmt = $conn->prepare("UPDATE pengguna SET nama=?, email=? WHERE id=?");
            $stmt->bind_param("ssi", $nama, $email, $id_user);
        }

        if ($stmt->execute()) {
            $pesan = "<div class='alert alert-success alert-dismissible fade show'>
                        <i class='fas fa-check-circle me-2'></i> Profil berhasil diperbarui!
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                      </div>";
            $_SESSION['nama'] = $nama; // Update session agar sidebar langsung berubah
        } else {
            $pesan = "<div class='alert alert-danger'>Gagal menyimpan: " . $conn->error . "</div>";
        }
        $stmt->close();
    }
}

// === 2. AMBIL DATA USER ===
$query = $conn->query("SELECT * FROM pengguna WHERE id='$id_user'");
$data_panitia = $query->fetch_assoc();
//$conn->close(); // Optional: biarkan koneksi terbuka jika di-include di tempat lain
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun - Panitia PPDB</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">

    <style>
        /* --- STYLE KHAS PANITIA (INDIGO) --- */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #ecf0f5; overflow-x: hidden; }
        
        /* SIDEBAR */
        .sidebar { width: 250px; height: 100vh; background-color: #283593; position: fixed; top: 0; left: 0; z-index: 1000; transition: 0.3s; }
        .sidebar-header { background-color: #1a237e; padding: 15px; color: white; text-align: center; font-weight: bold; font-size: 1.2rem; }
        .user-panel { padding: 20px; background-color: #1a237e; color: white; display: flex; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .user-panel img { width: 45px; height: 45px; border-radius: 50%; margin-right: 15px; border: 2px solid #9fa8da; }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #c5cae9; }
        
        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li { border-left: 3px solid transparent; }
        .sidebar-menu li a { color: #c5cae9; display: block; padding: 12px 15px; text-decoration: none; border-bottom: 1px solid rgba(255,255,255,0.05); transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { background-color: #303f9f; color: white; border-left-color: #ffca28; }
        .sidebar-menu i { width: 25px; }

        /* CONTENT */
        .main-content { margin-left: 250px; padding: 25px; transition: 0.3s; }
        .page-title { font-size: 1.5rem; font-weight: 600; color: #333; margin-bottom: 20px; }

        /* BOX STYLE */
        .box { background: white; border-top: 3px solid #283593; border-radius: 3px; box-shadow: 0 1px 1px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .box-header { padding: 15px; border-bottom: 1px solid #f4f4f4; display: flex; justify-content: space-between; align-items: center; }
        .box-title { font-size: 18px; margin: 0; font-weight: 600; color: #444; }
        .box-body { padding: 20px; }

        /* WIDGET PROFILE */
        .box-widget { border: none; position: relative; }
        .widget-header { height: 120px; background: #283593; text-align: center; padding-top: 30px; color: white; border-radius: 3px 3px 0 0; }
        .widget-image { width: 90px; height: 90px; border-radius: 50%; border: 3px solid white; margin: -45px auto 10px; background: #fff; overflow: hidden; }
        .widget-image img { width: 100%; height: 100%; object-fit: cover; }
        .widget-footer { background: #fff; padding: 20px; text-align: center; border-radius: 0 0 3px 3px; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-250px); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header"><i class="fas fa-school me-2"></i> PANITIA PPDB</div>
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random&color=fff" alt="User">
        <div class="user-info">
            <p><?= htmlspecialchars(substr($_SESSION['nama'], 0, 15)) ?></p>
            <span><i class="fas fa-circle text-success"></i> Online</span>
        </div>
    </div>
    <ul class="sidebar-menu">
        <li><a href="verifikasi.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="verifikasi_panitia.php"><i class="fas fa-clipboard-check"></i> Verifikasi Berkas</a></li>
        <li><a href="list_pendaftaran.php"><i class="fas fa-list"></i> List Pendaftar</a></li>
        
        <li class="header" style="padding:10px 15px; color:#c5cae9; font-size:12px; background:#1a237e; font-weight:bold; margin-top:10px;">LAINNYA</li>
        <li class="active"><a href="profil.php"><i class="fas fa-user-cog"></i> Pengaturan Akun</a></li>
        <li><a href="../acount/logout.php" class="text-warning"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="page-title">Profil Saya</div>
    <?= $pesan ?>

    <div class="row">
        
        <div class="col-md-4">
            <div class="box box-widget">
                <div class="widget-header">
                    <h4 class="m-0 fw-bold">PANITIA</h4>
                    <small>Verifikator Adm</small>
                </div>
                <div class="widget-image">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($data_panitia['nama']) ?>&background=3949ab&color=fff&size=128" alt="Avatar">
                </div>
                <div class="widget-footer">
                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($data_panitia['nama']) ?></h5>
                    <p class="text-muted mb-3"><?= htmlspecialchars($data_panitia['email']) ?></p>
                    <hr>
                    <div class="d-grid">
                        <button class="btn btn-outline-primary btn-sm disabled" style="border-color: #283593; color: #283593;">
                            <i class="fas fa-id-badge me-2"></i> Status: Aktif
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title"><i class="fas fa-user-edit me-2"></i> Edit Informasi Akun</h3>
                </div>
                <div class="box-body">
                    <form method="POST">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-user text-secondary"></i></span>
                                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data_panitia['nama']) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Email Login</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-envelope text-secondary"></i></span>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data_panitia['email']) ?>" required>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-3">
                            <label class="form-label fw-bold text-danger">Ubah Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-key text-danger"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak ingin mengubah password">
                            </div>
                            <div class="form-text text-muted">
                                <i class="fas fa-info-circle me-1"></i> Gunakan password yang kuat (kombinasi huruf & angka).
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary px-4" style="background-color: #283593; border-color: #283593;">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>