<?php
session_start();

// === 1. AUTH GUARD (Cek Login Khusus Kepsek) ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kepsek') {
    header("Location: ../acount/login.php");
    exit;
}

require "../config/koneksi.php";

$id_user = $_SESSION['user_id'];
$pesan = "";

// === 2. LOGIKA UPDATE PROFIL ===
if (isset($_POST['simpan'])) {
    $nama  = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $pass_baru = $_POST['password'];

    // Cek apakah password diubah?
    if (!empty($pass_baru)) {
        $password_hash = password_hash($pass_baru, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE pengguna SET nama = ?, email = ?, password_hash = ? WHERE id = ?");
        $stmt->bind_param("sssi", $nama, $email, $password_hash, $id_user);
    } else {
        $stmt = $conn->prepare("UPDATE pengguna SET nama = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nama, $email, $id_user);
    }

    if ($stmt->execute()) {
        $pesan = "<div class='alert alert-success alert-dismissible fade show'><i class='fas fa-check-circle'></i> Profil berhasil diperbarui! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        $_SESSION['nama'] = $nama; // Update session nama agar sidebar langsung berubah
    } else {
        $pesan = "<div class='alert alert-danger'><i class='fas fa-exclamation-circle'></i> Gagal update: " . $conn->error . "</div>";
    }
    $stmt->close();
}

// === 3. AMBIL DATA KEPSEK SAAT INI ===
$stmt_get = $conn->prepare("SELECT * FROM pengguna WHERE id = ?");
$stmt_get->bind_param("i", $id_user);
$stmt_get->execute();
$result = $stmt_get->get_result();
$data_kepsek = $result->fetch_assoc();
$stmt_get->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Kepala Sekolah</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">

    <style>
        /* --- COPY STYLE DARI KEPSEK.PHP AGAR SAMA PERSIS --- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ecf0f5;
            margin: 0;
            overflow-x: hidden;
        }

        /* SIDEBAR */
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
            width: 45px; height: 45px; border-radius: 50%; margin-right: 15px;
        }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #b8c7ce; }
        
        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li { border-left: 3px solid transparent; }
        .sidebar-menu li.header {
            color: #4b646f; background: #1a2226; padding: 10px 25px 10px 15px;
            font-size: 12px; text-transform: uppercase;
        }
        .sidebar-menu li a {
            color: #b8c7ce; text-decoration: none; display: block; padding: 12px 15px;
            font-size: 0.95rem; border-bottom: 1px solid rgba(255,255,255,0.02);
        }
        .sidebar-menu li a:hover, .sidebar-menu li.active a {
            background-color: #1e282c; color: white; border-left-color: #3c8dbc;
        }
        .sidebar-menu i { width: 25px; }

        /* CONTENT */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
        }
        .page-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 20px;
        }
        .page-title { font-size: 1.5rem; font-weight: 600; color: #333; }

        /* BOX STYLE (KOTAK PUTIH) */
        .box {
            position: relative; border-radius: 3px; background: #ffffff;
            border-top: 3px solid #d2d6de; margin-bottom: 20px; width: 100%;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        .box.box-primary { border-top-color: #3c8dbc; } /* Warna Biru Admin */
        
        .box-header {
            color: #444; display: block; padding: 10px; position: relative;
            border-bottom: 1px solid #f4f4f4;
        }
        .box-title { font-size: 18px; margin: 0; font-weight: 600; }
        .box-body { padding: 20px; }

        /* PROFILE SPECIFIC */
        .profile-user-img {
            margin: 0 auto;
            width: 100px;
            padding: 3px;
            border: 3px solid #d2d6de;
        }
        .profile-username { font-size: 21px; margin-top: 5px; }
        .profile-description { color: #999; font-size: 13px; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-250px); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-user-tie me-2"></i> KEPSEK PANEL
    </div>
    
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random" alt="User Image">
        <div class="user-info">
            <p><?= htmlspecialchars(substr($_SESSION['nama'], 0, 15)) ?></p>
            <span><i class="fas fa-circle text-success"></i> Online</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="header">MENU UTAMA</li>
        <li><a href="kepsek.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
        <li><a href="siswa_diterima.php"><i class="fas fa-user-graduate"></i> <span>Siswa Diterima</span></a></li>
        
        <li class="header">LAPORAN</li>
        <li><a href="rekap_pembayaran.php"><i class="fas fa-chart-line"></i> <span>Rekap Pembayaran</span></a></li>
        <li><a href="rekap_asal.php"><i class="fas fa-school"></i> <span>Asal Sekolah</span></a></li>
        
        <li class="header">LAINNYA</li>
        <li class="active"><a href="../kepala_sekolah/profil.php"><i class="fas fa-user-edit"></i> <span>Edit Profil</span></a></li>
        <li><a href="../acount/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
    </ul>
</div>

<div class="main-content">
    
    <div class="page-header">
        <div class="page-title">Pengaturan Profil</div>
    </div>

    <div class="row">
        
        <div class="col-md-3">
            <div class="box box-primary">
                <div class="box-body text-center">
                    <img class="profile-user-img rounded-circle img-fluid" src="https://ui-avatars.com/api/?name=<?= urlencode($data_kepsek['nama']) ?>&background=00c0ef&color=fff&size=128" alt="User profile picture">
                    <h3 class="profile-username text-center"><?= htmlspecialchars($data_kepsek['nama']) ?></h3>
                    <p class="text-muted text-center">Kepala Sekolah</p>
                    
                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item d-flex justify-content-between">
                            <b>Status</b> <span class="badge bg-success">Aktif</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <b>Role</b> <span class="badge bg-primary">Administrator</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            
            <?= $pesan ?>

            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Edit Data Diri</h3>
                </div>
                
                <div class="box-body">
                    <form class="form-horizontal" method="POST">
                        
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Nama Lengkap</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($data_kepsek['nama']) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Email Login</label>
                            <div class="col-sm-9">
                                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($data_kepsek['email']) ?>" required>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label text-danger">Password Baru</label>
                            <div class="col-sm-9">
                                <input type="password" class="form-control" name="password" placeholder="Kosongkan jika tidak ingin mengganti password">
                                <small class="text-muted"><i>*Hanya isi jika ingin mengubah password login.</i></small>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <div class="col-sm-offset-3 col-sm-9 text-end">
                                <button type="submit" name="simpan" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
                            </div>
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