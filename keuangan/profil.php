<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'keuangan') { header("Location: ../acount/login.php"); exit; }
require "../config/koneksi.php";

$pesan = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = htmlspecialchars($_POST['nama']); $email = htmlspecialchars($_POST['email']);
    $sql = "UPDATE pengguna SET nama='$nama', email='$email' WHERE id=".$_SESSION['user_id'];
    if (!empty($_POST['password'])) { $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); $sql = "UPDATE pengguna SET nama='$nama', email='$email', password_hash='$pass' WHERE id=".$_SESSION['user_id']; }
    if ($conn->query($sql)) { $pesan = "<div class='alert alert-success'>Profil berhasil disimpan!</div>"; $_SESSION['nama'] = $nama; }
}
$u = $conn->query("SELECT * FROM pengguna WHERE id=".$_SESSION['user_id'])->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Keuangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #ecf0f5; margin: 0; }
        .sidebar { width: 250px; height: 100vh; background: #004d40; position: fixed; top: 0; left: 0; z-index: 1000; }
        .sidebar-header { background: #00332a; padding: 15px; color: white; text-align: center; font-weight: bold; font-size: 1.2rem; }
        .user-panel { padding: 20px; background: #00332a; color: white; display: flex; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .user-panel img { width: 45px; height: 45px; border-radius: 50%; margin-right: 15px; border: 2px solid #80cbc4; }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #b2dfdb; }
        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li a { color: #b2dfdb; display: block; padding: 12px 15px; text-decoration: none; border-left: 3px solid transparent; transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { background: #00695c; color: white; border-left-color: #ffca28; }
        .main-content { margin-left: 250px; padding: 25px; transition: 0.3s; }
        .box { background: white; border-top: 3px solid #004d40; padding: 20px; border-radius: 3px; box-shadow: 0 1px 1px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header"><i class="fas fa-school me-2"></i> KEUANGAN</div>
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random&color=fff" alt="User">
        <div class="user-info"><p><?= substr($_SESSION['nama'],0,15) ?></p><span><i class="fas fa-circle text-success"></i> Online</span></div>
    </div>
  <ul class="sidebar-menu">
        <li><a href="pembayaran.php"><i class=""></i> Dashboard</a></li>
        <li><a href="verifikasi.php"><i class=""></i> Verifikasi Bayar</a></li>
        <li><a href="data.php"><i class=""></i> Data Transaksi</a></li>
        <li><a href="rekap.php"><i class=""></i> Laporan</a></li>
        <li><a href="profil.php"><i class=""></i> Profil</a></li>
        <li><a href="../acount/logout.php" class="text-warning"><i class=""></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <h3 class="fw-bold mb-4">Profil Saya</h3>
    <?= $pesan ?>
    <div class="row">
        <div class="col-md-4">
            <div class="box text-center">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($u['nama']) ?>&background=004d40&color=fff&size=128" class="rounded-circle mb-3">
                <h5 class="fw-bold"><?= $u['nama'] ?></h5>
                <p class="text-muted">Staf Keuangan</p>
            </div>
        </div>
        <div class="col-md-8">
            <div class="box">
                <form method="POST">
                    <div class="mb-3"><label class="fw-bold">Nama Lengkap</label><input type="text" name="nama" class="form-control" value="<?= $u['nama'] ?>" required></div>
                    <div class="mb-3"><label class="fw-bold">Email</label><input type="email" name="email" class="form-control" value="<?= $u['email'] ?>" required></div>
                    <div class="mb-3"><label class="fw-bold text-danger">Ganti Password</label><input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak diubah"></div>
                    <div class="text-end"><button class="btn btn-success px-4">Simpan</button></div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>