<?php
session_start();

// === 1. AUTH GUARD (Cek Login) ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../acount/login.php");
    exit;
}

require "../config/koneksi.php";

$id_admin = $_SESSION['user_id'];
$pesan = "";

// === 2. LOGIKA UPDATE PROFIL ===
if (isset($_POST['simpan'])) {
    $nama  = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $pass_baru = $_POST['password'];

    // Cek apakah password diubah?
    if (!empty($pass_baru)) {
        // Jika password diisi, update password juga
        $password_hash = password_hash($pass_baru, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE pengguna SET nama = ?, email = ?, password_hash = ? WHERE id = ?");
        $stmt->bind_param("sssi", $nama, $email, $password_hash, $id_admin);
    } else {
        // Jika password kosong, update nama & email saja
        $stmt = $conn->prepare("UPDATE pengguna SET nama = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nama, $email, $id_admin);
    }

    if ($stmt->execute()) {
        $pesan = "<div class='alert alert-success alert-dismissible fade show shadow-sm border-0'>
                    <i class='fas fa-check-circle me-2'></i> Profil berhasil diperbarui!
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                  </div>";
        // Update session nama agar sidebar langsung berubah
        $_SESSION['nama'] = $nama; 
    } else {
        $pesan = "<div class='alert alert-danger alert-dismissible fade show shadow-sm border-0'>
                    <i class='fas fa-times-circle me-2'></i> Gagal update: " . $conn->error . "
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                  </div>";
    }
    $stmt->close();
}

// === 3. AMBIL DATA ADMIN SAAT INI ===
$stmt_get = $conn->prepare("SELECT * FROM pengguna WHERE id = ?");
$stmt_get->bind_param("i", $id_admin);
$stmt_get->execute();
$result = $stmt_get->get_result();
$data_admin = $result->fetch_assoc();
$stmt_get->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - PPDB</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Logo -->
    <link rel="icon" type="image/png" href="../img/logo SMK.png">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ecf0f5;
            margin: 0;
            overflow-x: hidden;
        }

        /* --- SIDEBAR STYLE --- */
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #222d32;
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: all 0.3s;
        }
        .sidebar-header {
            background-color: #367fa9;
            padding: 15px;
            color: white;
            text-align: center;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .user-panel {
            padding: 20px;
            background-color: #1a2226;
            color: white;
            display: flex;
            align-items: center;
            border-bottom: 1px solid #4b646f;
        }
        .user-panel img {
            width: 45px; height: 45px; border-radius: 50%; margin-right: 15px; border: 2px solid #3c8dbc;
        }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #b8c7ce; }
        .user-info i { color: #3c763d; margin-right: 3px; }

        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li.header {
            color: #4b646f; background: #1a2226; padding: 10px 25px 10px 15px;
            font-size: 12px; text-transform: uppercase; letter-spacing: 1px;
        }
        .sidebar-menu li a {
            color: #b8c7ce; text-decoration: none; display: block; padding: 12px 15px;
            font-size: 0.95rem; border-left: 3px solid transparent;
            transition: all 0.3s;
        }
        .sidebar-menu li a:hover, .sidebar-menu li.active a {
            background-color: #1e282c; color: white; border-left-color: #3c8dbc;
        }
        .sidebar-menu i { width: 25px; text-align: center; }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 250px;
            padding: 25px;
            transition: all 0.3s;
        }

        /* --- BOX STYLE --- */
        .box {
            background: #fff; border-top: 3px solid #d2d6de; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 3px; 
            margin-bottom: 20px;
        }
        .box.box-primary { border-top-color: #3c8dbc; }
        
        .box-header {
            color: #333; padding: 15px; border-bottom: 1px solid #f4f4f4;
            display: flex; justify-content: space-between; align-items: center;
        }
        .box-title { font-size: 18px; margin: 0; font-weight: 600; }
        .box-body { padding: 20px; }

        /* AVATAR BIG */
        .profile-user-img {
            margin: 0 auto;
            width: 100px;
            padding: 3px;
            border: 3px solid #d2d6de;
            border-radius: 50%;
            display: block;
        }

        /* BUTTONS */
        .btn-theme {
            background-color: #3c8dbc; color: white; border: none;
        }
        .btn-theme:hover { background-color: #367fa9; color: white; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-250px); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-school me-2"></i> ADMIN PANEL
    </div>
    
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random" alt="User">
        <div class="user-info">
            <p><?= htmlspecialchars(substr($_SESSION['nama'], 0, 15)) ?></p>
            <span><i class="fas fa-circle text-success" style="font-size: 10px;"></i> Online</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="header">MENU UTAMA</li>
        <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
        <li><a href="validasi.php"><i class="fas fa-check-double"></i> <span>Validasi Final</span></a></li>
        <li><a href="data_master.php"><i class="fas fa-database"></i> <span>Data Master</span></a></li>
        <li><a href="data_users.php"><i class="fas fa-users-cog"></i> <span>Manajemen User</span></a></li>
        
        <li class="header">LAPORAN</li>
        <li><a href="rekap_keuangan.php"><i class="fas fa-file-invoice-dollar"></i> <span>Rekap Keuangan</span></a></li>
        <li><a href="rekap_wilayah.php"><i class="fas fa-map-marked-alt"></i> <span>Sebaran Wilayah</span></a></li>
        
        <li class="header">LAINNYA</li>
        <li class="active"><a href="../admin/profil.php"><i class="fas fa-user-edit"></i> <span>Edit Profil</span></a></li>
        <li><a href="../acount/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
    </ul>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">Pengaturan Profil</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Profil</li>
            </ol>
        </nav>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <?= $pesan ?>

            <div class="box box-primary">
                <div class="box-body box-profile">
                    <div class="text-center mb-4">
                        <img class="profile-user-img img-fluid img-circle"
                             src="https://ui-avatars.com/api/?name=<?= urlencode($data_admin['nama']) ?>&background=0d6efd&color=fff&size=128"
                             alt="User profile picture">
                        <h3 class="profile-username text-center mt-3"><?= htmlspecialchars($data_admin['nama']) ?></h3>
                        <p class="text-muted text-center">Administrator</p>
                    </div>

                    <form method="POST">
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Nama Lengkap</label>
                            <div class="col-sm-9">
                                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data_admin['nama']) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Email Login</label>
                            <div class="col-sm-9">
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data_admin['email']) ?>" required>
                            </div>
                        </div>

                        <hr class="my-4">
                        <div class="mb-3 row">
                            <div class="col-sm-3">
                                <label class="col-form-label fw-bold text-primary"><i class="fas fa-lock me-1"></i> Ganti Password</label>
                            </div>
                            <div class="col-sm-9">
                                <input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak ingin mengubah password">
                                <small class="text-muted">Minimal 8 karakter disarankan.</small>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="index.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="simpan" class="btn btn-theme">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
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