<?php
session_start();
require_once "../config/koneksi.php";

// Cek autentikasi
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pendaftar') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$pendaftar_id = null;
$status_pendaftaran = null; 
$status_pembayaran = null;
$tanggal_daftar = null;
$jumlah_berkas = 0;

// =====================================
// 1. AMBIL DATA UTAMA
// =====================================
$stmt_pendaftar = $conn->prepare("SELECT id, tanggal_daftar, status FROM pendaftar WHERE user_id = ?");
$stmt_pendaftar->bind_param("i", $user_id);
$stmt_pendaftar->execute();
$result_pendaftar = $stmt_pendaftar->get_result();

if ($result_pendaftar->num_rows > 0) {
    $data_pendaftar = $result_pendaftar->fetch_assoc();
    $pendaftar_id = $data_pendaftar['id'];
    $status_pendaftaran = $data_pendaftar['status'];
    $tanggal_daftar = $data_pendaftar['tanggal_daftar'];

    // Cek Jumlah Berkas
    $q_berkas = $conn->query("SELECT COUNT(*) as total FROM pendaftar_berkas WHERE pendaftar_id = $pendaftar_id");
    $jumlah_berkas = $q_berkas->fetch_assoc()['total'];

    // Cek Status Pembayaran
    $stmt_pembayaran = $conn->prepare("SELECT status FROM pembayaran WHERE pendaftar_id = ? ORDER BY id DESC LIMIT 1");
    $stmt_pembayaran->bind_param("i", $pendaftar_id);
    $stmt_pembayaran->execute();
    $result_pembayaran = $stmt_pembayaran->get_result();

    if ($result_pembayaran->num_rows > 0) {
        $status_pembayaran = $result_pembayaran->fetch_assoc()['status'];
    }
    $stmt_pembayaran->close();
}
$stmt_pendaftar->close();


// =====================================
// LOGIKA MAPPING STATUS (VISUALISASI)
// =====================================

// Default States
$st_register = ['icon' => 'bi-check-circle-fill', 'text' => 'Selesai', 'class' => 'text-success'];
$st_otp      = ['icon' => 'bi-check-circle-fill', 'text' => 'Selesai', 'class' => 'text-success']; 
$st_form     = ['icon' => 'bi-x-circle-fill', 'text' => 'Belum Diisi', 'class' => 'text-danger'];
$st_berkas   = ['icon' => 'bi-x-circle-fill', 'text' => 'Belum Diupload', 'class' => 'text-danger'];
$st_verif    = ['icon' => 'bi-hourglass-split', 'text' => 'Menunggu Upload', 'class' => 'text-muted'];
$st_bayar    = ['icon' => 'bi-dash-circle', 'text' => 'Belum Tahap Ini', 'class' => 'text-muted'];
$st_hasil    = ['icon' => 'bi-dash-circle', 'text' => 'Menunggu', 'class' => 'text-muted'];

// 1. Formulir Biodata
if ($pendaftar_id) {
    $st_form = ['icon' => 'bi-check-circle-fill', 'text' => 'Selesai', 'class' => 'text-success'];
    $st_verif = ['icon' => 'bi-hourglass-split', 'text' => 'Menunggu Verifikasi', 'class' => 'text-warning'];
}

// 2. Upload Berkas
if ($jumlah_berkas > 0) {
    $st_berkas = ['icon' => 'bi-check-circle-fill', 'text' => 'Sudah Diupload', 'class' => 'text-success'];
} elseif ($pendaftar_id) {
    $st_berkas = ['icon' => 'bi-exclamation-circle-fill', 'text' => 'Wajib Upload', 'class' => 'text-warning fw-bold'];
}

// 3. Verifikasi Admin (REVISI DI SINI)
// Jika status ADM_PASS, LULUS, atau TIDAK_LULUS, berarti verifikasi berkas SUDAH LEWAT (Selesai)
if (in_array($status_pendaftaran, ['ADM_PASS', 'LULUS', 'TIDAK_LULUS'])) {
    $st_verif = ['icon' => 'bi-check-circle-fill', 'text' => 'Lulus Berkas', 'class' => 'text-success'];
    
    // Jika belum bayar, munculkan peringatan bayar
    if ($status_pembayaran != 'DITERIMA') {
        $st_bayar = ['icon' => 'bi-exclamation-circle-fill', 'text' => 'Belum Bayar', 'class' => 'text-danger'];
    }
} elseif ($status_pendaftaran === 'ADM_REJECT') {
    $st_verif = ['icon' => 'bi-x-circle-fill', 'text' => 'Ditolak (Cek Berkas)', 'class' => 'text-danger'];
    $st_berkas = ['icon' => 'bi-exclamation-triangle-fill', 'text' => 'Perlu Perbaikan', 'class' => 'text-danger'];
}

// 4. Pembayaran
if ($status_pembayaran === 'DITERIMA') {
    $st_bayar = ['icon' => 'bi-check-circle-fill', 'text' => 'Lunas / Terverifikasi', 'class' => 'text-success'];
    // Jika belum ada keputusan akhir (masih ADM_PASS), berarti menunggu seleksi
    if ($status_pendaftaran == 'ADM_PASS') {
        $st_hasil = ['icon' => 'bi-hourglass-split', 'text' => 'Menunggu Seleksi Akhir', 'class' => 'text-warning'];
    }
} elseif ($status_pembayaran === 'PENDING') {
    $st_bayar = ['icon' => 'bi-hourglass-split', 'text' => 'Sedang Diverifikasi', 'class' => 'text-warning'];
} elseif ($status_pembayaran === 'DITOLAK') {
    $st_bayar = ['icon' => 'bi-x-circle-fill', 'text' => 'Pembayaran Ditolak', 'class' => 'text-danger'];
}

// 5. Hasil Akhir
if ($status_pendaftaran === 'LULUS') {
    $st_hasil = ['icon' => 'bi-trophy-fill', 'text' => 'SELAMAT! ANDA DITERIMA', 'class' => 'text-success fw-bold'];
} elseif ($status_pendaftaran === 'TIDAK_LULUS') {
    $st_hasil = ['icon' => 'bi-emoji-frown-fill', 'text' => 'MAAF, TIDAK LULUS', 'class' => 'text-danger fw-bold'];
}


// =====================================
// TENTUKAN TOMBOL AKSI (NEXT STEP)
// =====================================
$tombol_aksi = "";
$link_aksi = "#";
$btn_class = "btn-secondary"; // Default

if (!$pendaftar_id) {
    $tombol_aksi = "Isi Formulir Pendaftaran";
    $link_aksi = "../ppdb.php";
    $btn_class = "btn-primary";
} elseif ($jumlah_berkas == 0 || $status_pendaftaran == 'ADM_REJECT') {
    $tombol_aksi = "Upload / Perbaiki Berkas";
    $link_aksi = "upload_berkas.php";
    $btn_class = "btn-warning";
} elseif ($status_pendaftaran == 'SUBMIT') {
    $tombol_aksi = "Menunggu Verifikasi Admin...";
    $link_aksi = "#";
    $btn_class = "btn-secondary disabled";
} elseif ($status_pendaftaran == 'ADM_PASS' && $status_pembayaran != 'DITERIMA') {
    $tombol_aksi = "Lakukan Pembayaran";
    $link_aksi = "../pembayaran.php";
    $btn_class = "btn-success";
} elseif ($status_pendaftaran == 'LULUS') {
    $tombol_aksi = "Kembali ke Profil";
    $link_aksi = "profil.php";
    $btn_class = "btn-primary";
} else {
    $tombol_aksi = "Kembali ke Profil";
    $link_aksi = "profil.php";
    $btn_class = "btn-outline-primary";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<title>Progres Pendaftaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="icon" type="image/png" href="../img/logo SMK.png">
<style>
    body { background-color: #f8f9fa; }
    .progress-card { border: none; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    .step-icon { font-size: 1.2rem; margin-right: 8px; }
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="../index.php">
      <img src="../img/logo SMK.png" alt="Logo" width="35" class="me-2">
      SMK Bakti Nusantara 666
    </a>
    <div class="ms-auto">
      <a href="profil.php" class="btn btn-outline-primary btn-sm">Profil Saya</a>
      <a href="logout.php" class="btn btn-danger btn-sm ms-2">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="card progress-card p-4 bg-white">
                <h3 class="text-primary mb-4 fw-bold">
                    <i class="bi bi-list-task"></i> Progres Pendaftaran Anda
                </h3>

                <div class="alert alert-info border-0 shadow-sm" role="alert">
                    <h5 class="alert-heading">Halo, <?= htmlspecialchars($_SESSION['nama']) ?>!</h5>
                    <p class="mb-0">Berikut adalah status terkini pendaftaran Anda.</p>
                    <?php if ($tanggal_daftar): ?>
                        <small class="text-muted"><i class="bi bi-calendar-event"></i> Terdaftar sejak: <?= date('d M Y', strtotime($tanggal_daftar)) ?></small>
                    <?php endif; ?>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th width="40%">Tahap</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1. Register Akun</td>
                                <td class="<?= $st_register['class'] ?>">
                                    <i class="bi <?= $st_register['icon'] ?> step-icon"></i> <?= $st_register['text'] ?>
                                </td>
                            </tr>
                            <tr>
                                <td>2. Formulir Biodata</td>
                                <td class="<?= $st_form['class'] ?>">
                                    <i class="bi <?= $st_form['icon'] ?> step-icon"></i> <?= $st_form['text'] ?>
                                </td>
                            </tr>
                            <tr>
                                <td>3. Upload Berkas</td>
                                <td class="<?= $st_berkas['class'] ?>">
                                    <i class="bi <?= $st_berkas['icon'] ?> step-icon"></i> <?= $st_berkas['text'] ?>
                                </td>
                            </tr>
                            <tr>
                                <td>4. Verifikasi Admin</td>
                                <td class="<?= $st_verif['class'] ?>">
                                    <i class="bi <?= $st_verif['icon'] ?> step-icon"></i> <?= $st_verif['text'] ?>
                                </td>
                            </tr>
                            <tr>
                                <td>5. Pembayaran</td>
                                <td class="<?= $st_bayar['class'] ?>">
                                    <i class="bi <?= $st_bayar['icon'] ?> step-icon"></i> <?= $st_bayar['text'] ?>
                                </td>
                            </tr>
                            <tr class="table-light">
                                <td><strong>6. Hasil Akhir</strong></td>
                                <td class="<?= $st_hasil['class'] ?>">
                                    <i class="bi <?= $st_hasil['icon'] ?> step-icon"></i> <?= $st_hasil['text'] ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-grid gap-2 mt-4 d-md-flex justify-content-md-center">
                    <?php if($link_aksi != '#'): ?>
                        <a href="<?= $link_aksi ?>" class="btn <?= $btn_class ?> btn-lg px-5 shadow-sm">
                            <?= $tombol_aksi ?> <i class="bi bi-arrow-right"></i>
                        </a>
                    <?php else: ?>
                        <button class="btn <?= $btn_class ?> btn-lg px-5 shadow-sm" disabled>
                            <?= $tombol_aksi ?>
                        </button>
                    <?php endif; ?>
                    
                    <?php if($link_aksi !== 'profil.php'): ?>
                        <a href="profil.php" class="btn btn-outline-secondary btn-lg">
                            Kembali ke Profil
                        </a>
                    <?php endif; ?>
                    <?php if($link_aksi !== 'pembayaran.php'): ?>
                        <a href="../pembayaran.php" class="btn btn-outline-secondary btn-lg">
                            Lanjut ke Pembayaran
                        </a>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>

<footer class="text-center text-white mt-auto p-3" style="background:#007bff;">
  <small>© <?= date('Y'); ?> SMK Bakti Nusantara 666 | Progres Pendaftaran</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>