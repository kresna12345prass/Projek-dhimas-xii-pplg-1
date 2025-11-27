<?php
session_start();
require_once "../config/koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pendaftar') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$query = "SELECT p.*, j.nama AS jurusan, pds.nama AS nama_siswa, pds.nisn, p.status 
          FROM pendaftar p 
          LEFT JOIN jurusan j ON p.jurusan_id = j.id 
          LEFT JOIN pendaftar_data_siswa pds ON p.id = pds.pendaftar_id 
          WHERE p.user_id = '$user_id'";
$res = $conn->query($query);
$data = $res->fetch_assoc();

// Logic Stepper
$step = 1; 
$status_badge = '<span class="badge bg-secondary">Belum Daftar</span>';
$alert_class = "alert-secondary";
$status_text = "Silakan isi formulir pendaftaran.";

if ($data) {
    $step = 2; 
    $status_badge = '<span class="badge bg-warning text-dark">Verifikasi</span>';
    $alert_class = "alert-warning";
    $status_text = "Data Anda sedang diperiksa panitia.";

    if ($data['status'] == 'ADM_PASS') {
        $step = 3; 
        $status_badge = '<span class="badge bg-info">Lulus Berkas</span>';
        $alert_class = "alert-info";
        $status_text = "Berkas diterima. Silakan lanjut pembayaran.";
    } elseif ($data['status'] == 'ADM_REJECT') {
        $step = 2; 
        $status_badge = '<span class="badge bg-danger">Ditolak</span>';
        $alert_class = "alert-danger";
        $status_text = "Berkas ditolak. Periksa kembali upload Anda.";
    } elseif ($data['status'] == 'LULUS') {
        $step = 4;
        $status_badge = '<span class="badge bg-success">DITERIMA</span>';
        $alert_class = "alert-success";
        $status_text = "Selamat! Anda dinyatakan DITERIMA.";
    } elseif ($data['status'] == 'TIDAK_LULUS') {
        $step = 4;
        $status_badge = '<span class="badge bg-dark">Tidak Lulus</span>';
        $alert_class = "alert-dark";
        $status_text = "Mohon maaf, Anda belum lolos seleksi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Siswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
<link rel="icon" type="image/png" href="../img/logo SMK.png">
<style>
    body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
    .card-profile { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    /* Stepper Simple */
    .steps { display: flex; justify-content: space-between; position: relative; margin-bottom: 30px; }
    .steps::before { content: ""; position: absolute; top: 15px; left: 0; width: 100%; height: 2px; background: #e9ecef; z-index: 0; }
    .step-item { position: relative; z-index: 1; text-align: center; width: 25%; }
    .step-circle { width: 30px; height: 30px; border-radius: 50%; background: #e9ecef; color: #999; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; font-weight: bold; border: 3px solid #f0f2f5; }
    .step-item.active .step-circle { background: #0d6efd; color: white; }
    .step-item.completed .step-circle { background: #198754; color: white; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="../index.php">Dashboard Siswa</a>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-profile p-4 text-center mb-3">
                <div class="mb-3">
                    <i class="fas fa-user-circle fa-4x text-primary"></i>
                </div>
                <h5 class="fw-bold"><?= htmlspecialchars($_SESSION['nama']) ?></h5>
                <p class="text-muted small">Calon Siswa</p>
                <hr>
                <div class="d-grid gap-2 text-start">
                    <a href="../index.php" class="btn btn-light text-primary fw-bold"><i class="fas fa-home me-2"></i> Dashboard</a>
                    <a href="../ppdb.php" class="btn btn-light text-dark"><i class="fas fa-edit me-2"></i> Isi Biodata</a>
                    <a href="upload_berkas.php" class="btn btn-light text-dark"><i class="fas fa-upload me-2"></i> Upload Berkas</a>
                    <?php if(isset($data['status']) && $data['status'] == 'ADM_PASS'): ?>
                        <a href="../pembayaran.php" class="btn btn-success text-white"><i class="fas fa-wallet me-2"></i> Pembayaran</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-profile p-4">
                <h5 class="fw-bold mb-4">Status Pendaftaran</h5>
                
                <div class="steps">
                    <div class="step-item completed">
                        <div class="step-circle"><i class="fas fa-check"></i></div>
                        <div class="small">Akun</div>
                    </div>
                    <div class="step-item <?= ($step >= 2) ? 'completed' : 'active' ?>">
                        <div class="step-circle">2</div>
                        <div class="small">Biodata</div>
                    </div>
                    <div class="step-item <?= ($step >= 3) ? 'completed' : (($step == 2) ? 'active' : '') ?>">
                        <div class="step-circle">3</div>
                        <div class="small">Verifikasi</div>
                    </div>
                    <div class="step-item <?= ($step >= 4) ? 'completed' : (($step == 3) ? 'active' : '') ?>">
                        <div class="step-circle">4</div>
                        <div class="small">Pengumuman</div>
                    </div>
                </div>

                <div class="alert <?= $alert_class ?> d-flex align-items-center mb-4">
                    <i class="fas fa-info-circle fa-2x me-3"></i>
                    <div>
                        <strong>Status: <?= $status_badge ?></strong><br>
                        <?= $status_text ?>
                    </div>
                </div>

                <?php if($data): ?>
                <table class="table table-borderless">
                    <tr><td width="30%" class="text-muted">No. Pendaftaran</td><td class="fw-bold"><?= $data['no_pendaftaran'] ?></td></tr>
                    <tr><td class="text-muted">Nama Lengkap</td><td class="fw-bold"><?= htmlspecialchars($data['nama_siswa']) ?></td></tr>
                    <tr><td class="text-muted">NISN</td><td class="fw-bold"><?= htmlspecialchars($data['nisn']) ?></td></tr>
                    <tr><td class="text-muted">Jurusan</td><td class="fw-bold text-primary"><?= htmlspecialchars($data['jurusan']) ?></td></tr>
                </table>
                <?php else: ?>
                    <p class="text-center text-muted py-3">Anda belum mengisi formulir pendaftaran.</p>
                <?php endif; ?>
                
                </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>