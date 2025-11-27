<?php
session_start();
require_once "config/koneksi.php";

// 1. Cek Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pendaftar') {
    header("Location: acount/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$pesan = "";

// 2. Ambil Data Pendaftar
// Menggunakan query aman untuk mendapatkan ID Pendaftar
$stmt = $conn->prepare("SELECT id, no_pendaftaran FROM pendaftar WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$data_pendaftar = $result->fetch_assoc();

// Jika belum daftar biodata, lempar kembali
if (!$data_pendaftar) {
    echo "<script>alert('Harap isi biodata pendaftaran terlebih dahulu!'); window.location='ppdb.php';</script>";
    exit;
}

$pendaftar_id = $data_pendaftar['id'];
$no_reg = $data_pendaftar['no_pendaftaran'];

// 3. Cek Status Pembayaran
$cek_bayar = $conn->query("SELECT * FROM pembayaran WHERE pendaftar_id = '$pendaftar_id' ORDER BY id DESC LIMIT 1");
$data_bayar = $cek_bayar->fetch_assoc();

// === PROSES UPLOAD ===
if (isset($_POST['kirim'])) {
    
    // Setting Nominal Tetap (Agar tidak diubah-ubah lewat inspect element)
    $jumlah_fix = 250000; 
    
    $file = $_FILES['bukti'];
    $allow = ['jpg', 'jpeg', 'png'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);

    // Validasi Ekstensi & Ukuran
    if (!in_array(strtolower($ext), $allow)) {
        $pesan = "<div class='alert alert-danger shadow-sm'>Format file harus JPG atau PNG.</div>";
    } elseif ($file['size'] > 2000000) { 
        $pesan = "<div class='alert alert-danger shadow-sm'>Ukuran file terlalu besar (Maks 2MB).</div>";
    } else {
        
        // Nama File Unik
        $nama_file = "BUKTI_" . $no_reg . "_" . time() . "." . $ext;
        $folder = "uploads/bukti/";
        
        // Buat folder otomatis jika belum ada
        if (!is_dir($folder)) { mkdir($folder, 0777, true); }

        // Proses Upload
        if (move_uploaded_file($file['tmp_name'], $folder . $nama_file)) {
            
            // Simpan ke Database
            $sql = "INSERT INTO pembayaran (pendaftar_id, jumlah, bukti_bayar, status, tanggal_bayar) VALUES (?, ?, ?, 'PENDING', NOW())";
            $stmt_ins = $conn->prepare($sql);

            if ($stmt_ins) {
                $stmt_ins->bind_param("ids", $pendaftar_id, $jumlah_fix, $nama_file);
                
                if ($stmt_ins->execute()) {
                    // Sukses
                    echo "<script>alert('Bukti pembayaran berhasil dikirim! Tunggu verifikasi admin.'); window.location='pembayaran.php';</script>";
                } else {
                    $pesan = "<div class='alert alert-danger'>Gagal menyimpan ke database. Error: " . $stmt_ins->error . "</div>";
                }
                $stmt_ins->close();
            } else {
                $pesan = "<div class='alert alert-danger'>Database Error (Prepare Failed). Hubungi Admin.</div>";
            }

        } else {
            $pesan = "<div class='alert alert-danger'>Gagal mengupload gambar. Pastikan folder uploads/bukti ada.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - PPDB Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="img/logo SMK.png">
    
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .payment-card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow: hidden; }
        
        /* Bagian Kiri (Instruksi) */
        .bg-info-side { background: linear-gradient(135deg, #0d6efd 0%, #0043a8 100%); color: white; padding: 30px; }
        .atm-card { background: rgba(255,255,255,0.15); border-radius: 10px; padding: 20px; margin-top: 20px; position: relative; border: 1px solid rgba(255,255,255,0.2); }
        .rek-number { font-family: 'Courier New', monospace; font-size: 1.6rem; font-weight: bold; letter-spacing: 1px; display: block; margin-top: 10px;}
        .btn-copy { position: absolute; top: 15px; right: 15px; background: rgba(0,0,0,0.3); border: none; color: white; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; cursor: pointer; transition: 0.2s; }
        .btn-copy:hover { background: rgba(0,0,0,0.5); }

        /* Bagian Kanan (Form) */
        .form-side { padding: 40px; background: white; }
        .upload-area { border: 2px dashed #dee2e6; border-radius: 10px; padding: 25px; text-align: center; cursor: pointer; transition: 0.3s; background: #f8f9fa; }
        .upload-area:hover { border-color: #0d6efd; background: #eef5ff; }
        .status-card { padding: 40px; text-align: center; border-radius: 15px; background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm mb-5 py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="index.php">
            <img src="img/logo SMK.png" width="30" class="me-2"> PPDB Online
        </a>
        <a href="acount/profil.php" class="btn btn-outline-secondary btn-sm rounded-pill px-4">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
</nav>

<div class="container pb-5">
    
    <?= $pesan ?>

    <?php if ($data_bayar && $data_bayar['status'] != 'DITOLAK'): ?>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <?php if ($data_bayar['status'] == 'PENDING'): ?>
                    <div class="status-card border-warning border-top border-5">
                        <i class="fas fa-clock fa-4x text-warning mb-3"></i>
                        <h2 class="fw-bold text-dark">Pembayaran Sedang Diproses</h2>
                        <p class="text-muted">Bukti pembayaran Anda sedang kami verifikasi. Mohon tunggu 1x24 jam.</p>
                        <button class="btn btn-warning text-white px-4 rounded-pill mt-3" disabled>Status: Menunggu</button>
                    </div>
                <?php else: ?>
                    <div class="status-card border-success border-top border-5">
                        <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                        <h2 class="fw-bold text-dark">Pembayaran Lunas!</h2>
                        <p class="text-muted">Terima kasih. Administrasi Anda telah lengkap.</p>
                        <a href="acount/profil.php" class="btn btn-primary px-5 rounded-pill mt-3 shadow">Kembali ke Dashboard</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    <?php else: ?>
        
        <?php if ($data_bayar && $data_bayar['status'] == 'DITOLAK'): ?>
            <div class="alert alert-danger text-center shadow-sm border-0 mb-4">
                <i class="fas fa-times-circle me-2"></i> 
                <strong>Pembayaran Ditolak!</strong> Bukti tidak jelas. Silakan upload ulang.
            </div>
        <?php endif; ?>

        <div class="card payment-card">
            <div class="row g-0">
                
                <div class="col-lg-5 bg-info-side">
                    <h4 class="mb-4 fw-bold">Instruksi Pembayaran</h4>
                    <p class="small opacity-75">Transfer biaya pendaftaran melalui ATM, M-Banking, atau E-Wallet ke rekening sekolah berikut:</p>
                    
                    <div class="atm-card">
                        <button class="btn-copy" onclick="copyRek()"><i class="fas fa-copy"></i> Salin</button>
                        <div class="d-flex align-items-center mb-2">
                            <img src="img/mandiri.png" height="25" style="background:white; padding:2px 5px; border-radius:4px;">
                            <span class="ms-2 fw-bold">Bank Mandiri</span>
                        </div>
                        <span class="small text-white-50">Nomor Rekening</span>
                        <span class="rek-number" id="noRek">1310012345678</span>
                        <div class="small mt-2">a.n SMK BAKTI NUSANTARA 666</div>
                    </div>

                    <div class="mt-4">
                        <h6 class="fw-bold">Catatan Penting:</h6>
                        <ul class="ps-3 small opacity-90">
                            <li class="mb-1">Pastikan nominal transfer tepat <b>Rp 250.000</b>.</li>
                            <li class="mb-1">Simpan struk/screenshot bukti transfer.</li>
                            <li>Upload bukti (foto) pada formulir di samping.</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-7 form-side">
                    <h4 class="fw-bold text-dark mb-4">Konfirmasi Pembayaran</h4>
                    
                    <form method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Nominal Transfer</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold border-end-0">Rp</span>
                                <input type="text" class="form-control form-control-lg border-start-0 bg-light fw-bold text-dark" value="250.000" readonly>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Upload Bukti</label>
                            <div class="upload-area" onclick="document.getElementById('fileInput').click()">
                                <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                <p class="mb-0 fw-bold text-dark">Pilih Foto / Struk</p>
                                <small class="text-muted">JPG/PNG, Maks. 2MB</small>
                            </div>
                            <input type="file" name="bukti" id="fileInput" class="d-none" accept="image/*" required onchange="previewFile()">
                            <div id="fileName" class="mt-2 text-success small fw-bold"></div>
                        </div>

                        <button type="submit" name="kirim" class="btn btn-success w-100 py-3 fw-bold rounded-3 shadow-sm">
                            <i class="fas fa-paper-plane me-2"></i> KIRIM BUKTI SEKARANG
                        </button>

                    </form>
                </div>

            </div>
        </div>
    <?php endif; ?>

</div>

<script>
function copyRek() { navigator.clipboard.writeText("1310012345678"); alert("No. Rekening Disalin!"); }
function previewFile() { 
    const file = document.getElementById('fileInput').files[0]; 
    if(file) document.getElementById('fileName').innerHTML = '<i class="fas fa-check"></i> ' + file.name; 
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>