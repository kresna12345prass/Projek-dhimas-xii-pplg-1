<?php
// ppdb.php
session_start();
require_once "config/koneksi.php";

// Data Statis (Nantinya bisa diambil dari database tabel 'settings' atau 'profil_sekolah')
$nama_sekolah = "SMK Bakti Nusantara 666";
$alamat       = "Jl. Percobaan No. 65, Cileunyi, Bandung, Jawa Barat 40622";
$email        = "info@smkbn666.sch.id";
$telepon      = "08987889110";
$kepsek       = "Deni Danis Suara, ST., M.Kom";

// Logika untuk menentukan status login dan URL dashboard
$is_logged_in = isset($_SESSION['user_id']); 
$display_name = $is_logged_in ? $_SESSION['nama'] : 'Akun';

// === 1. CEK KEAMANAN ===
// Hanya user dengan role 'pendaftar' yang boleh akses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pendaftar') {
    header("Location: acount/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama_user = $_SESSION['nama']; // Ambil nama dari session untuk navbar

// === 2. CEK DUPLIKASI ===
// Jika sudah pernah mengisi form, langsung lempar ke Dashboard Progress
$cek = $conn->query("SELECT id FROM pendaftar WHERE user_id = '$user_id'");
if ($cek->num_rows > 0) {
    header("Location: acount/progress.php");
    exit;
}

// === 3. AMBIL DATA MASTER ===
$gelombang = $conn->query("SELECT * FROM gelombang WHERE aktif=1 LIMIT 1")->fetch_assoc();
$jurusan_res = $conn->query("SELECT * FROM jurusan");
$wilayah_res = $conn->query("SELECT * FROM wilayah ORDER BY kecamatan ASC");

// Jika tidak ada gelombang aktif
if (!$gelombang) {
    $pesan_tutup = "<div class='container py-5 text-center'><div class='alert alert-danger'><h3>Mohon maaf, Pendaftaran sedang ditutup.</h3><p>Silakan tunggu informasi selanjutnya.</p><a href='index.php' class='btn btn-primary'>Kembali ke Beranda</a></div></div>";
}

// === 4. PROSES PENYIMPANAN (SAAT TOMBOL DIKLIK) ===
if (isset($_POST['simpan']) && $gelombang) {
    $conn->begin_transaction();
    try {
        // 1. Insert ke tabel PENDAFTAR
        $no_reg = "REG-" . date("Ymd") . rand(100,999);
        $gel_id = $gelombang['id'];
        $jur_id = $_POST['jurusan_id'];
        
        $stmt1 = $conn->prepare("INSERT INTO pendaftar (user_id, no_pendaftaran, gelombang_id, jurusan_id, status) VALUES (?, ?, ?, ?, 'SUBMIT')");
        $stmt1->bind_param("isii", $user_id, $no_reg, $gel_id, $jur_id);
        $stmt1->execute();
        $pendaftar_id = $conn->insert_id;

        // 2. Insert ke tabel DATA SISWA
        $stmt2 = $conn->prepare("INSERT INTO pendaftar_data_siswa (pendaftar_id, nik, nisn, nama, jk, tmp_lahir, tgl_lahir, alamat, wilayah_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt2->bind_param("isssssssi", $pendaftar_id, $_POST['nik'], $_POST['nisn'], $_POST['nama'], $_POST['jk'], $_POST['tmp_lahir'], $_POST['tgl_lahir'], $_POST['alamat'], $_POST['wilayah_id']);
        $stmt2->execute();

        // 3. Insert ke tabel DATA ORTU
        $stmt3 = $conn->prepare("INSERT INTO pendaftar_data_ortu (pendaftar_id, nama_ayah, pekerjaan_ayah, hp_ayah, nama_ibu, pekerjaan_ibu, hp_ibu) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt3->bind_param("issssss", $pendaftar_id, $_POST['nama_ayah'], $_POST['pek_ayah'], $_POST['hp_ayah'], $_POST['nama_ibu'], $_POST['pek_ibu'], $_POST['hp_ibu']);
        $stmt3->execute();

        // 4. Insert ke tabel ASAL SEKOLAH
        $stmt4 = $conn->prepare("INSERT INTO pendaftar_asal_sekolah (pendaftar_id, npsn, nama_sekolah, kabupaten, nilai_rata) VALUES (?, ?, ?, ?, ?)");
        $stmt4->bind_param("isssd", $pendaftar_id, $_POST['npsn'], $_POST['asal_sekolah'], $_POST['kab_sekolah'], $_POST['nilai_rata']);
        $stmt4->execute();

        $conn->commit();
        echo "<script>alert('Pendaftaran Berhasil! Data Anda telah tersimpan.'); window.location='acount/progress.php';</script>";
    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Gagal Menyimpan: " . $e->getMessage() . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir PPDB - SMK BN 666</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="img/logo SMK.png">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .form-section-title {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 20px;
            margin-top: 30px;
            color: #0d6efd;
            font-weight: bold;
            text-transform: uppercase;
        }
        .card { border-radius: 15px; overflow: hidden; }
        .card-header { background: linear-gradient(135deg, #0d6efd, #0a58ca); }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="index.php">
     <img src="img/logo SMK.png" alt="Logo" width="40" height="40" class="me-2"><?= $nama_sekolah; ?>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="ppdb.php">PPDB</a></li>
         <li class="nav-item"><a href="pembayaran.php" class="nav-link">Pembayaran</a></li>
        <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link" href="fasilitas.php">Fasilitas</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
      </ul>

      <div class="dropdown ms-3">
        <button class="btn btn-primary dropdown-toggle btn-sm px-4 rounded-pill fw-bold shadow-sm" type="button" id="dropdownAkun" data-bs-toggle="dropdown">
          <i class="fas fa-user-circle me-1"></i> <?= htmlspecialchars($display_name); ?>
        </button>
        <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
          <?php if ($is_logged_in): ?>
            <li><a class="dropdown-item fw-bold text-primary" href="<?= $dashboard_url ?>"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="acount/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
          <?php else: ?>
            <li><a class="dropdown-item" href="acount/login.php"><i class="fas fa-sign-in-alt me-2"></i> Login</a></li>
            <li><a class="dropdown-item" href="acount/register.php"><i class="fas fa-user-plus me-2"></i> Daftar Akun</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</nav>

<?php if (isset($pesan_tutup)): ?>
    <?= $pesan_tutup ?>
<?php else: ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="card shadow-lg border-0">
                <div class="card-header text-white text-center py-4">
                    <h3 class="fw-bold mb-1"><i class="fas fa-file-signature me-2"></i>Formulir Pendaftaran</h3>
                    <p class="mb-0 opacity-75">Gelombang: <?= htmlspecialchars($gelombang['nama']) ?> (Tahun Ajaran <?= htmlspecialchars($gelombang['tahun']) ?>)</p>
                </div>
                
                <div class="card-body p-5">
                    <div class="alert alert-info border-0 shadow-sm mb-4">
                        <i class="fas fa-info-circle me-2"></i> Silakan isi data dengan benar dan lengkap sesuai dokumen resmi (Ijazah/KK).
                    </div>

                    <form method="POST">
                        
                        <!-- A. JURUSAN -->
                        <h5 class="form-section-title"><i class="fas fa-graduation-cap me-2"></i>A. Pilihan Kompetensi Keahlian</h5>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Pilih Jurusan yang Diminati <span class="text-danger">*</span></label>
                            <select name="jurusan_id" class="form-select form-select-lg" required>
                                <option value="">-- Pilih Jurusan --</option>
                                <?php mysqli_data_seek($jurusan_res, 0); // Reset pointer ?>
                                <?php while($j = $jurusan_res->fetch_assoc()): ?>
                                    <option value="<?= $j['id'] ?>"><?= htmlspecialchars($j['nama']) ?> (Sisa Kuota: <?= htmlspecialchars($j['kuota']) ?>)</option>
                                <?php endwhile; ?>
                            </select>
                            <div class="form-text">Pastikan pilihan jurusan sesuai dengan minat dan bakat Anda.</div>
                        </div>

                        <!-- B. DATA SISWA -->
                        <h5 class="form-section-title"><i class="fas fa-user me-2"></i>B. Data Diri Calon Siswa</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap (Sesuai Ijazah) <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($nama_user) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NISN <span class="text-danger">*</span></label>
                                <input type="number" name="nisn" class="form-control" placeholder="Nomor Induk Siswa Nasional" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIK <span class="text-danger">*</span></label>
                                <input type="number" name="nik" class="form-control" placeholder="Nomor Induk Kependudukan" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="jk" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                <input type="text" name="tmp_lahir" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" name="tgl_lahir" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat Lengkap (Jalan, RT/RW, Desa/Kelurahan) <span class="text-danger">*</span></label>
                                <textarea name="alamat" class="form-control" rows="2" required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Kecamatan Domisili <span class="text-danger">*</span></label>
                                <select name="wilayah_id" class="form-select" required>
                                    <option value="">-- Pilih Kecamatan --</option>
                                    <?php mysqli_data_seek($wilayah_res, 0); ?>
                                    <?php while($w = $wilayah_res->fetch_assoc()): ?>
                                        <option value="<?= $w['id'] ?>"><?= htmlspecialchars($w['kecamatan']) ?> - <?= htmlspecialchars($w['kabupaten']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <!-- C. DATA ORTU -->
                        <h5 class="form-section-title"><i class="fas fa-users me-2"></i>C. Data Orang Tua / Wali</h5>
                        <div class="row g-3">
                            <!-- Ayah -->
                            <div class="col-md-6">
                                <label class="form-label">Nama Ayah <span class="text-danger">*</span></label>
                                <input type="text" name="nama_ayah" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pekerjaan Ayah <span class="text-danger">*</span></label>
                                <input type="text" name="pek_ayah" class="form-control" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">No HP Ayah</label>
                                <input type="number" name="hp_ayah" class="form-control" placeholder="Contoh: 0812...">
                            </div>
                            
                            <div class="col-12"><hr class="text-muted"></div>

                            <!-- Ibu -->
                            <div class="col-md-6">
                                <label class="form-label">Nama Ibu <span class="text-danger">*</span></label>
                                <input type="text" name="nama_ibu" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pekerjaan Ibu <span class="text-danger">*</span></label>
                                <input type="text" name="pek_ibu" class="form-control" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">No HP Ibu</label>
                                <input type="number" name="hp_ibu" class="form-control" placeholder="Contoh: 0812...">
                            </div>
                        </div>

                        <!-- D. DATA SEKOLAH -->
                        <h5 class="form-section-title"><i class="fas fa-school me-2"></i>D. Data Asal Sekolah</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Sekolah Asal <span class="text-danger">*</span></label>
                                <input type="text" name="asal_sekolah" class="form-control" placeholder="Contoh: SMPN 1 Cileunyi" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NPSN Sekolah (Opsional)</label>
                                <input type="number" name="npsn" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kabupaten/Kota Sekolah <span class="text-danger">*</span></label>
                                <input type="text" name="kab_sekolah" class="form-control" placeholder="Contoh: Bandung" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nilai Rata-rata Rapor (Semester 1-5) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="nilai_rata" class="form-control" placeholder="Contoh: 85.50" required>
                            </div>
                        </div>

                        <!-- TOMBOL SUBMIT -->
                        <div class="mt-5 d-grid">
                            <div class="alert alert-warning text-center shadow-sm">
                                <i class="fas fa-exclamation-triangle me-2"></i> Harap periksa kembali data Anda sebelum mengirim. Data yang sudah dikirim tidak dapat diubah secara mandiri.
                            </div>
                            <button type="submit" name="simpan" class="btn btn-primary btn-lg fw-bold p-3 shadow" onclick="return confirm('Apakah Anda yakin data sudah benar?');">
                                <i class="fas fa-paper-plane me-2"></i> KIRIM PENDAFTARAN
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>