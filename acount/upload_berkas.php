<?php
session_start();
require_once "../config/koneksi.php";

// === 1. OTENTIKASI & OTORISASI ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pendaftar') {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$pesan = "";

// === 2. AMBIL ID PENDAFTAR ===
$stmt_pendaftar = $conn->prepare("SELECT id FROM pendaftar WHERE user_id = ?");
$stmt_pendaftar->bind_param("i", $user_id);
$stmt_pendaftar->execute();
$result_pendaftar = $stmt_pendaftar->get_result();
if ($result_pendaftar->num_rows == 0) {
    header("Location: ../ppdb.php");
    exit;
}
$pendaftar_id = $result_pendaftar->fetch_assoc()['id'];
$stmt_pendaftar->close();

// === 3. KONFIGURASI UPLOAD ===
$upload_dir = "../uploads/berkas/"; // Path ini sudah benar (relative)
$max_size = 2 * 1024 * 1024; // 2 MB
$allowed_types = ['pdf', 'jpg', 'jpeg', 'png'];

// === 4. LOGIKA PROSES UPLOAD (POST) YANG DISEMPURNAKAN ===
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file_berkas'])) {
    
    $jenis_berkas = $_POST['jenis_berkas'];
    $file = $_FILES['file_berkas'];
    $old_file_url_to_delete = null;

    // Validasi 1: Cek error bawaan PHP
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $pesan = "<div class='alert alert-danger'>Terjadi error saat upload (Error code: {$file['error']}).</div>";
    }
    // Validasi 2: Cek Ukuran
    elseif ($file['size'] > $max_size) {
        $pesan = "<div class='alert alert-danger'>File terlalu besar. Maksimal 2 MB.</div>";
    } 
    else {
        // Validasi 3: Cek Tipe/Ekstensi
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_types)) {
            $pesan = "<div class='alert alert-danger'>Tipe file tidak diizinkan. Hanya 'pdf', 'jpg', 'jpeg', 'png'.</div>";
        } else {
            // === Lolos Validasi Awal ===

            // 1. Buat nama file baru yang aman
            $nama_file_baru = strtolower($jenis_berkas) . "_" . $pendaftar_id . "_" . time() . "." . $ext;
            $target_path = $upload_dir . $nama_file_baru;
            $url_file_db = "uploads/berkas/" . $nama_file_baru; 
            $ukuran_kb = (int)($file['size'] / 1024);

            // =================================================================
            // === REVISI: Cek dan Buat Folder Tujuan Jika Belum Ada ===
            // =================================================================
            if (!is_dir($upload_dir)) {
                // Coba buat folder secara rekursif (true)
                if (!mkdir($upload_dir, 0777, true)) {
                    // Jika GAGAL membuat folder
                    $pesan = "<div class='alert alert-danger'>GAGAL MEMBUAT FOLDER. Harap buat folder secara manual di: <strong>$upload_dir</strong></div>";
                }
            }
            
            // 2. Pindahkan file baru (Hanya jika $pesan masih kosong)
            if (empty($pesan)) {
                if (move_uploaded_file($file['tmp_name'], $target_path)) {
                    
                    // 3. File baru berhasil dipindah, lanjutkan operasi database
                    $conn->begin_transaction();
                    try {
                        // 3a. Cari file lama untuk dihapus
                        $stmt_find_old = $conn->prepare("SELECT url FROM pendaftar_berkas WHERE pendaftar_id = ? AND jenis = ?");
                        $stmt_find_old->bind_param("is", $pendaftar_id, $jenis_berkas);
                        $stmt_find_old->execute();
                        $result_old = $stmt_find_old->get_result();
                        if ($result_old->num_rows > 0) {
                            $old_file_url_to_delete = $result_old->fetch_assoc()['url'];
                            
                            // 3b. Hapus record DB lama
                            $stmt_delete = $conn->prepare("DELETE FROM pendaftar_berkas WHERE pendaftar_id = ? AND jenis = ?");
                            $stmt_delete->bind_param("is", $pendaftar_id, $jenis_berkas);
                            $stmt_delete->execute();
                        }
                        $stmt_find_old->close();

                        // 3c. Insert record DB baru
                        $stmt_insert = $conn->prepare("INSERT INTO pendaftar_berkas (pendaftar_id, jenis, nama_file, url, ukuran_kb, uploaded_at) VALUES (?, ?, ?, ?, ?, NOW())");
                        $stmt_insert->bind_param("isssi", $pendaftar_id, $jenis_berkas, $nama_file_baru, $url_file_db, $ukuran_kb);
                        $stmt_insert->execute();

                        // 4. Commit transaksi
                        $conn->commit();
                        $pesan = "<div class='alert alert-success'>Berkas " . htmlspecialchars($jenis_berkas) . " berhasil diupload/diganti.</div>";

                        // 5. Hapus file fisik lama (setelah DB sukses)
                        if ($old_file_url_to_delete && file_exists("../" . $old_file_url_to_delete)) {
                            unlink("../" . $old_file_url_to_delete); 
                        }

                    } catch (Exception $e) {
                        // Jika DB Gagal, batalkan
                        $conn->rollback();
                        // Hapus file baru yang sudah terlanjur diupload (orphan file)
                        if (file_exists($target_path)) {
                            unlink($target_path);
                        }
                        $pesan = "<div class='alert alert-danger'>Gagal menyimpan data ke database. Error: " . $e->getMessage() . "</div>";
                    }

                } else {
                    // Ini adalah error yang Anda dapatkan (versi lebih jelas)
                    $pesan = "<div class='alert alert-danger'>Gagal memindahkan file ke folder tujuan ($target_path). Pastikan server memiliki izin TULIS (write permission) ke folder tersebut.</div>";
                }
            }
            // =================================================================
            // === AKHIR REVISI ===
            // =================================================================
        }
    }
}

// === 5. LOGIKA TAMPILAN (GET) ===
// (Tidak ada perubahan dari sini ke bawah, kode HTML Anda sudah baik)
$uploaded_files = [];
$query_berkas = $conn->prepare("SELECT jenis, nama_file, url, uploaded_at, valid, catatan FROM pendaftar_berkas WHERE pendaftar_id = ?");
$query_berkas->bind_param("i", $pendaftar_id);
$query_berkas->execute();
$result_berkas = $query_berkas->get_result();
while ($row = $result_berkas->fetch_assoc()) {
    $uploaded_files[$row['jenis']] = $row; 
}
$query_berkas->close();
$conn->close();

// === PERBAIKAN UX: Pisahkan berkas wajib dan opsional ===
$berkas_wajib = ['IJAZAH', 'AKTA', 'KK'];
$berkas_opsional = ['RAPOR', 'KIP', 'KKS'];

// Helper function untuk render baris tabel (Anti Duplikat Kode)
function render_berkas_row($jenis_berkas, $uploaded_files) {
    $html = "<tr><td><strong>" . htmlspecialchars($jenis_berkas) . "</strong></td>";
    
    if (isset($uploaded_files[$jenis_berkas])) {
        $file = $uploaded_files[$jenis_berkas];
        $status_badge = 'badge bg-success';
        $status_text = 'Sudah Diupload';
        
        if ($file['valid'] == 1) {
            $status_badge = 'badge bg-primary';
            $status_text = 'Tervalidasi';
        } elseif (!empty($file['catatan'])) {
            $status_badge = 'badge bg-danger';
            $status_text = 'Ditolak (Lihat Catatan)';
        }
        
        $html .= "<td><span class=\"$status_badge\"><i class=\"bi bi-check-circle\"></i> $status_text</span></td>";
        $html .= "<td><small class=\"text-danger\">" . htmlspecialchars($file['catatan'] ?? '') . "</small></td>";
        $html .= "<td><a href=\"../" . htmlspecialchars($file['url']) . "\" target=\"_blank\" class=\"btn btn-info btn-sm\"><i class=\"bi bi-eye\"></i> Lihat</a></td>";
    } else {
        $html .= "<td><span class=\"badge bg-warning text-dark\"><i class=\"bi bi-exclamation-triangle\"></i> Belum Diupload</span></td>";
        $html .= "<td>-</td><td>-</td>";
    }
    $html .= "</tr>";
    echo $html;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<title>Upload Berkas Pendaftaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="icon" type="image/png" href="../img/logo SMK.png">
<style>
    body { background-color: #f8f9fa; }
    .card-upload {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        padding: 30px;
        margin-top: 30px;
    }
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
      <a href="profil.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-person"></i> Profil Saya</a>
      <a href="logout.php" class="btn btn-danger btn-sm ms-2"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </div>
</nav>

<div class="container col-md-9"> <div class="card-upload">
        <h3 class="text-primary mb-4"><i class="bi bi-file-earmark-arrow-up"></i> Upload Berkas Pendaftaran</h3>

        <?= $pesan ?>

        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <strong><i class="bi bi-shield-lock"></i> Berkas Wajib</strong>
            </div>
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Jenis Berkas</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($berkas_wajib as $jenis) render_berkas_row($jenis, $uploaded_files); ?>
                </tbody>
            </table>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <strong><i class="bi bi-info-circle"></i> Berkas Opsional (Jika Ada)</strong>
            </div>
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Jenis Berkas</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($berkas_opsional as $jenis) render_berkas_row($jenis, $uploaded_files); ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <div class="card-header">
                <strong>Upload / Ganti Berkas</strong>
            </div>
            <div class="card-body">
                <p>Pilih jenis berkas dan file yang akan diupload (Maks 2MB, format: pdf, jpg, png).</p>
                <form method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label">Jenis Berkas</label>
                            <select name="jenis_berkas" class="form-select" required>
                                <option value="">-- Pilih Jenis --</option>
                                <optgroup label="Berkas Wajib">
                                    <?php foreach ($berkas_wajib as $jenis): ?>
                                    <option value="<?= $jenis ?>"><?= $jenis ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                                <optgroup label="Berkas Opsional">
                                    <?php foreach ($berkas_opsional as $jenis): ?>
                                    <option value="<?= $jenis ?>"><?= $jenis ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label">Pilih File</label>
                            <input type="file" name="file_berkas" class="form-control" required accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100 mt-3">
                        <i class="bi bi-upload"></i> Upload Berkas Sekarang
                    </button>
                </form>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="progress.php" class="btn btn-primary"><i class="bi bi-arrow-left"></i> Kembali ke Progres</a>
        </div>
    </div>
</div>

<footer class="text-center text-white mt-5 p-3" style="background:#007bff;">
  <small>© <?= date('Y'); ?> SMK Bakti Nusantara 666 | Upload Berkas</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>