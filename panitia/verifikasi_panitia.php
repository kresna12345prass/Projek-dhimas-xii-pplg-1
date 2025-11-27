<?php
session_start();

// === 1. AUTH GUARD (Cek Login Panitia) ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'verifikator_adm') {
    header("Location: ../acount/login.php");
    exit;
}
require "../config/koneksi.php";

// === 2. LOGIKA UPDATE STATUS (Terima/Tolak) ===
$pesan_notif = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pendaftar_id'])) {
    $pid = $_POST['pendaftar_id'];
    $status = ($_POST['aksi'] == 'lulus') ? 'ADM_PASS' : 'ADM_REJECT';
    $admin_name = $_SESSION['nama']; // Nama panitia yang login
    
    // Update status dan catat siapa yang memverifikasi
    $stmt = $conn->prepare("UPDATE pendaftar SET status=?, user_verifikasi_adm=?, tgl_verifikasi_adm=NOW() WHERE id=?");
    $stmt->bind_param("ssi", $status, $admin_name, $pid);
    
    if ($stmt->execute()) {
        $pesan_notif = "<div class='alert alert-success alert-dismissible fade show'><i class='fas fa-check-circle me-2'></i> Status berhasil diperbarui! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $pesan_notif = "<div class='alert alert-danger'>Gagal update: " . $conn->error . "</div>";
    }
    $stmt->close();
}

// === 3. AMBIL DATA PENDAFTAR ===
// Pastikan SELECT p.* mengambil semua kolom termasuk nama file (foto, file_kk, dll)
$query = "SELECT p.*, pds.nama, pds.nisn, j.nama AS jurusan 
          FROM pendaftar p 
          LEFT JOIN pendaftar_data_siswa pds ON p.id = pds.pendaftar_id 
          LEFT JOIN jurusan j ON p.jurusan_id = j.id 
          ORDER BY CASE WHEN p.status = 'SUBMIT' THEN 0 ELSE 1 END, p.tanggal_daftar ASC";
$data = $conn->query($query)->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Berkas - Panitia PPDB</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">

    <style>
        /* --- STYLE KHAS PANITIA (INDIGO) --- */
        body { font-family: 'Segoe UI', sans-serif; background: #ecf0f5; overflow-x: hidden; }
        
        /* SIDEBAR */
        .sidebar { width: 250px; height: 100vh; background-color: #283593; position: fixed; top: 0; left: 0; z-index: 1000; transition: 0.3s; }
        .sidebar-header { background-color: #1a237e; padding: 15px; color: white; text-align: center; font-weight: bold; font-size: 1.2rem; }
        .user-panel { padding: 20px; background-color: #1a237e; color: white; display: flex; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .user-panel img { width: 45px; height: 45px; border-radius: 50%; margin-right: 15px; border: 2px solid #9fa8da; }
        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li a { color: #c5cae9; display: block; padding: 12px 15px; text-decoration: none; border-left: 3px solid transparent; transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { background-color: #303f9f; color: white; border-left-color: #ffca28; }
        .sidebar-menu i { width: 25px; }

        /* CONTENT */
        .main-content { margin-left: 250px; padding: 25px; transition: 0.3s; }
        .box { background: white; border-top: 3px solid #283593; border-radius: 3px; box-shadow: 0 1px 1px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .box-header { padding: 15px; border-bottom: 1px solid #f4f4f4; display: flex; justify-content: space-between; align-items: center; }
        .box-title { font-size: 18px; margin: 0; font-weight: 600; color: #444; }

        /* MODAL STYLING */
        .modal-header { background-color: #283593; color: white; }
        .modal-title { font-weight: bold; }
        .btn-close { filter: invert(1); } /* Tombol close jadi putih */

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-250px); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header"><i class="fas fa-school me-2"></i> PANITIA PPDB</div>
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random&color=fff" alt="User">
        <div class="user-info">
            <p style="margin:0; font-weight:600;"><?= htmlspecialchars(substr($_SESSION['nama'], 0, 15)) ?></p>
            <span style="font-size:0.8rem; color:#c5cae9;"><i class="fas fa-circle text-success"></i> Online</span>
        </div>
    </div>
    <ul class="sidebar-menu">
        <li><a href="verifikasi.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li class="active"><a href="verifikasi_panitia.php"><i class="fas fa-clipboard-check"></i> Verifikasi Berkas</a></li>
        <li><a href="list_pendaftaran.php"><i class="fas fa-list"></i> List Pendaftar</a></li>
        <li style="padding:10px 15px; color:#c5cae9; font-size:12px; background:#1a237e; font-weight:bold;">LAINNYA</li>
        <li><a href="profil.php"><i class="fas fa-user-cog"></i> Pengaturan Akun</a></li>
        <li><a href="../acount/logout.php" class="text-warning"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <h3 class="fw-bold mb-3">Verifikasi Berkas</h3>
    <?= $pesan_notif ?>

    <div class="box">
        <div class="box-header">
            <h3 class="box-title"><i class="fas fa-tasks me-2"></i> Antrean Pendaftar</h3>
            <input type="text" id="searchInput" class="form-control" style="width: 250px; border-radius: 20px;" placeholder="Cari Nama / NISN...">
        </div>
        <div class="box-body table-responsive">
            <table class="table table-hover table-striped align-middle" id="tableVerif">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Nama Siswa</th>
                        <th>NISN</th>
                        <th>Status Saat Ini</th>
                        <th class="text-center" style="width: 250px;">Aksi & Berkas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($data)): ?>
                        <tr><td colspan="4" class="text-center p-4">Belum ada data pendaftar.</td></tr>
                    <?php else: ?>
                        <?php foreach($data as $row): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-secondary"><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['nisn']) ?></td>
                            <td>
                                <?php 
                                    if($row['status']=='SUBMIT') echo '<span class="badge bg-warning text-dark"><i class="fas fa-clock"></i> Menunggu</span>';
                                    elseif($row['status']=='ADM_PASS') echo '<span class="badge bg-success"><i class="fas fa-check"></i> Lulus</span>';
                                    elseif($row['status']=='ADM_REJECT') echo '<span class="badge bg-danger"><i class="fas fa-times"></i> Ditolak</span>';
                                    else echo '<span class="badge bg-secondary">'.$row['status'].'</span>';
                                ?>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-primary btn-lihat-berkas"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalBerkas"
                                    data-nama="<?= htmlspecialchars($row['nama']) ?>"
                                    data-foto="<?= htmlspecialchars($row['foto'] ?? '') ?>" 
                                    data-kk="<?= htmlspecialchars($row['file_kk'] ?? '') ?>"
                                    data-ijazah="<?= htmlspecialchars($row['file_ijazah'] ?? '') ?>"
                                    data-akta="<?= htmlspecialchars($row['file_akta'] ?? '') ?>">
                                    <i class="fas fa-eye"></i> Berkas
                                </button>

                                <form method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status verifikasi siswa ini?');">
                                    <input type="hidden" name="pendaftar_id" value="<?= $row['id'] ?>">
                                    <button type="submit" name="aksi" value="lulus" class="btn btn-sm btn-success" title="Terima Berkas" <?= ($row['status']=='ADM_PASS')?'disabled':'' ?>><i class="fas fa-check"></i></button>
                                    <button type="submit" name="aksi" value="tolak" class="btn btn-sm btn-danger" title="Tolak Berkas" <?= ($row['status']=='ADM_REJECT')?'disabled':'' ?>><i class="fas fa-times"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBerkas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-folder-open me-2"></i> Berkas: <span id="modalNamaSiswa"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-5 text-center border-end">
                        <h6 class="fw-bold mb-3">Pas Foto</h6>
                        <div class="bg-light p-3 rounded">
                            <img id="previewFoto" src="" class="img-fluid rounded shadow-sm" alt="Pas Foto" style="max-height: 250px; object-fit: cover;">
                            <p id="noFoto" class="text-danger small mt-2 d-none"><i class="fas fa-times-circle"></i> Siswa belum upload foto</p>
                        </div>
                    </div>
                    
                    <div class="col-md-7">
                        <h6 class="fw-bold mb-3">Dokumen Pendukung</h6>
                        <div class="list-group">
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-file-alt text-primary me-2"></i> Kartu Keluarga</div>
                                <a id="linkKK" href="#" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i> Buka</a>
                                <span id="noKK" class="badge bg-secondary d-none">Kosong</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-certificate text-warning me-2"></i> Ijazah / SKL</div>
                                <a id="linkIjazah" href="#" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i> Buka</a>
                                <span id="noIjazah" class="badge bg-secondary d-none">Kosong</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-baby text-success me-2"></i> Akta Kelahiran</div>
                                <a id="linkAkta" href="#" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i> Buka</a>
                                <span id="noAkta" class="badge bg-secondary d-none">Kosong</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // 1. Script Pencarian Tabel
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#tableVerif tbody tr');
        rows.forEach(row => {
            let text = row.cells[0].innerText + " " + row.cells[1].innerText;
            row.style.display = text.toLowerCase().includes(filter) ? '' : 'none';
        });
    });

    // 2. Script Modal Berkas (PERBAIKAN PATH FOLDER)
    const modalBerkas = document.getElementById('modalBerkas');
    modalBerkas.addEventListener('show.bs.modal', function (event) {
        
        // --- PENTING: ATUR LOKASI FOLDER DI SINI ---
        // Jika file ada di folder "uploads" sejajar dengan folder "panitia"
        const folderUploads = "../uploads/"; 
        
        // Tombol yang diklik
        const button = event.relatedTarget; 

        // Ambil data
        const nama = button.getAttribute('data-nama');
        const foto = button.getAttribute('data-foto');
        const kk = button.getAttribute('data-kk');
        const ijazah = button.getAttribute('data-ijazah');
        const akta = button.getAttribute('data-akta');

        // Set Nama di Judul Modal
        document.getElementById('modalNamaSiswa').textContent = nama;

        // Fungsi Helper
        function updateFileDisplay(btnId, badgeId, fileName) {
            const btn = document.getElementById(btnId);
            const badge = document.getElementById(badgeId);
            
            if (fileName && fileName.trim() !== "") {
                btn.href = folderUploads + fileName; // Gabungkan Path + Nama File
                btn.classList.remove('d-none');
                badge.classList.add('d-none');
            } else {
                btn.href = "#";
                btn.classList.add('d-none');
                badge.classList.remove('d-none');
            }
        }

        // Update Tampilan Foto
        const imgFoto = document.getElementById('previewFoto');
        const txtNoFoto = document.getElementById('noFoto');
        
        if (foto && foto.trim() !== "") {
            imgFoto.src = folderUploads + foto;
            imgFoto.classList.remove('d-none');
            txtNoFoto.classList.add('d-none');
        } else {
            imgFoto.classList.add('d-none');
            txtNoFoto.classList.remove('d-none');
        }

        // Update Tampilan Dokumen
        updateFileDisplay('linkKK', 'noKK', kk);
        updateFileDisplay('linkIjazah', 'noIjazah', ijazah);
        updateFileDisplay('linkAkta', 'noAkta', akta);
    });
</script>

</body>
</html>