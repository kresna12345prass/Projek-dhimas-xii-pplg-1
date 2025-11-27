<?php
session_start();

// === AUTH GUARD ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../acount/login.php");
    exit;
}

require "../config/koneksi.php";
$pesan_notif = ""; 

// Ambil ID user dari URL
$user_id_to_edit = $_GET['id'] ?? null;
if (!$user_id_to_edit) {
    header("Location: data_users.php");
    exit;
}

// === PROSES UPDATE ===
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_user'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $aktif = $_POST['aktif'];
    $password_baru = $_POST['password_baru'];

    if (empty($nama) || empty($email) || empty($role)) {
        $pesan_notif = "<div class='alert alert-danger'>Nama, Email, dan Role wajib diisi.</div>";
    } else {
        if (!empty($password_baru)) {
            // Update dengan password
            $hashed = password_hash($password_baru, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE pengguna SET nama=?, email=?, role=?, aktif=?, password_hash=? WHERE id=?");
            $stmt->bind_param("sssisi", $nama, $email, $role, $aktif, $hashed, $user_id_to_edit);
        } else {
            // Update tanpa password
            $stmt = $conn->prepare("UPDATE pengguna SET nama=?, email=?, role=?, aktif=? WHERE id=?");
            $stmt->bind_param("sssii", $nama, $email, $role, $aktif, $user_id_to_edit);
        }

        if ($stmt->execute()) {
            $_SESSION['pesan_sukses'] = "Data user <strong>$nama</strong> berhasil diperbarui.";
            header("Location: data_users.php");
            exit;
        } else {
            $pesan_notif = "<div class='alert alert-danger'>Gagal update: " . $conn->error . "</div>";
        }
    }
}

// === AMBIL DATA ===
$stmt = $conn->prepare("SELECT * FROM pengguna WHERE id = ?");
$stmt->bind_param("i", $user_id_to_edit);
$stmt->execute();
$user_data = $stmt->get_result()->fetch_assoc();

if (!$user_data) {
    header("Location: data_users.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Admin PPDB</title>
    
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

        /* MAIN CONTENT */
        .main-content { margin-left: 250px; padding: 25px; }

        /* CARD STYLE */
        .box {
            background: #fff; border-top: 3px solid #d2d6de; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 3px; 
            margin-bottom: 20px;
        }
        .box.box-primary { border-top-color: #3c8dbc; }
        
        .box-header {
            color: #333; padding: 15px; border-bottom: 1px solid #f4f4f4;
        }
        .box-title { font-size: 18px; margin: 0; font-weight: 600; }
        .box-body { padding: 20px; }

        /* FORM CONTROL */
        .form-label { font-weight: 500; color: #555; margin-bottom: 5px; }
        .form-control, .form-select {
            border-radius: 4px;
            padding: 10px 15px;
            border: 1px solid #ddd;
            font-size: 0.95rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #3c8dbc;
            box-shadow: none;
        }
        .text-help { font-size: 0.85rem; color: #888; margin-top: 5px; }

        /* BUTTONS */
        .btn-save { background-color: #198754; color: white; padding: 8px 20px; border: none; border-radius: 4px; }
        .btn-save:hover { background-color: #146c43; color: white; }
        
        .btn-cancel { 
            background-color: #fff; color: #555; padding: 8px 20px; 
            border: 1px solid #ddd; border-radius: 4px; margin-left: 10px;
            text-decoration: none; display: inline-block;
        }
        .btn-cancel:hover { background-color: #f4f4f4; color: #333; }

        /* PASSWORD FIELD BG */
        .bg-password-field { background-color: #f0f3f5; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-250px); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header"><i class="fas fa-school me-2"></i> ADMIN PANEL</div>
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
        <li class="active"><a href="data_users.php"><i class="fas fa-users-cog"></i> <span>Manajemen User</span></a></li>
        <li class="header">LAINNYA</li>
        <li><a href="../acount/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
    </ul>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    
    <div class="d-flex align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">Edit User: <span class="text-primary"><?= htmlspecialchars($user_data['nama']) ?></span></h3>
    </div>

    <?= $pesan_notif ?>

    <div class="box box-primary">
        <div class="box-header">
            <h3 class="box-title">Form Edit Data Pengguna</h3>
        </div>
        
        <div class="box-body">
            <form method="POST">
                
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($user_data['nama']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email (Username Login)</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user_data['email']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="admin" <?= ($user_data['role']=='admin')?'selected':'' ?>>Admin</option>
                        <option value="verifikator_adm" <?= ($user_data['role']=='verifikator_adm')?'selected':'' ?>>Panitia (Verifikator)</option>
                        <option value="keuangan" <?= ($user_data['role']=='keuangan')?'selected':'' ?>>Keuangan</option>
                        <option value="kepsek" <?= ($user_data['role']=='kepsek')?'selected':'' ?>>Kepala Sekolah</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label d-block">Status</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="aktif" id="aktif1" value="1" <?= ($user_data['aktif']==1)?'checked':'' ?>>
                        <label class="form-check-label" for="aktif1">Aktif</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="aktif" id="aktif0" value="0" <?= ($user_data['aktif']==0)?'checked':'' ?>>
                        <label class="form-check-label" for="aktif0">Tidak Aktif</label>
                    </div>
                </div>

                <div class="p-3 rounded bg-password-field mb-4">
                    <label class="form-label">Password Baru (Opsional)</label>
                    <input type="password" name="password_baru" class="form-control border-0 shadow-none" placeholder="...">
                    <div class="text-help"><i class="fas fa-info-circle me-1"></i> Kosongkan jika tidak ingin mengubah password.</div>
                </div>

                <div class="d-flex">
                    <button type="submit" name="update_user" class="btn-save">
                        <i class="fas fa-save me-2"></i> Simpan Perubahan
                    </button>
                    <a href="data_users.php" class="btn-cancel">
                        <i class="fas fa-times-circle me-2"></i> Batal
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>