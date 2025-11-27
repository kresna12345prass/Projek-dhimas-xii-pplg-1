<?php
session_start();
// Hanya Admin yang boleh akses halaman ini
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../acount/login.php");
    exit;
}
require "../config/koneksi.php";

$pesan = "";

// LOGIKA TAMBAH USER
if (isset($_POST['tambah'])) {
    $nama  = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $pass  = $_POST['password'];
    $role  = $_POST['role'];

    // Cek Email
    $cek = $conn->query("SELECT id FROM pengguna WHERE email = '$email'");
    if ($cek->num_rows > 0) {
        $pesan = "<div class='alert alert-danger'>Email sudah digunakan user lain!</div>";
    } else {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO pengguna (nama, email, password_hash, role, aktif) VALUES (?, ?, ?, ?, 1)");
        $stmt->bind_param("ssss", $nama, $email, $hashed, $role);
        
        if ($stmt->execute()) {
            $pesan = "<div class='alert alert-success'>User staf berhasil ditambahkan!</div>";
        } else {
            $pesan = "<div class='alert alert-danger'>Gagal menambah user.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah User Staf - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #ecf0f5; }
        .sidebar { width: 250px; height: 100vh; background: #222d32; position: fixed; top: 0; left: 0; padding-top: 20px; }
        .sidebar a { color: #b8c7ce; display: block; padding: 12px 20px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover, .sidebar .active { background: #1e282c; border-left: 3px solid #3c8dbc; color: white; }
        .main-content { margin-left: 250px; padding: 25px; }
        .box { background: white; border-top: 3px solid #3c8dbc; border-radius: 3px; box-shadow: 0 1px 1px rgba(0,0,0,0.1); padding: 20px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center text-white fw-bold mb-4">ADMIN PANEL</h4>
    <a href="index.php">Dashboard</a>
    <a href="validasi.php">Validasi Final</a>
    <a href="data_master.php">Data Master</a>
    <a href="data_users.php" class="active">Data Users</a>
    <a href="rekap_keuangan.php">Laporan Keuangan</a>
    <a href="rekap_wilayah.php">Sebaran Wilayah</a>
    <a href="../acount/logout.php" class="text-danger mt-4">Logout</a>
</div>

<div class="main-content">
    <h3 class="fw-bold mb-4">Tambah User Staf Baru</h3>
    
    <div class="row">
        <div class="col-md-6">
            <?= $pesan ?>
            <div class="box">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Email (Username)</label>
                        <input type="email" name="email" class="form-control" placeholder="email@sekolah.id" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Password Akun" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Role / Jabatan</label>
                        <select name="role" class="form-select" required>
                            <option value="">-- Pilih Jabatan --</option>
                            <option value="admin">Admin (Super User)</option>
                            <option value="verifikator_adm">Panitia (Verifikator)</option>
                            <option value="keuangan">Staf Keuangan</option>
                            <option value="kepsek">Kepala Sekolah</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="data_users.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
                        <button type="submit" name="tambah" class="btn btn-primary"><i class="fas fa-save me-2"></i> Simpan User</button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="alert alert-info shadow-sm border-0">
                <h5><i class="fas fa-info-circle me-2"></i> Informasi Hak Akses</h5>
                <hr>
                <ul class="mb-0 small">
                    <li class="mb-2"><b>Admin:</b> Akses penuh ke seluruh sistem, manajemen user, dan data master.</li>
                    <li class="mb-2"><b>Panitia:</b> Memverifikasi berkas pendaftar dan melihat list siswa.</li>
                    <li class="mb-2"><b>Keuangan:</b> Memverifikasi bukti pembayaran dan mencetak laporan keuangan.</li>
                    <li><b>Kepala Sekolah:</b> Hanya melihat dashboard monitoring dan laporan eksekutif.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

</body>
</html>