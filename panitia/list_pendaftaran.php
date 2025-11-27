<?php
session_start();

// === AUTH GUARD ===
// Cek apakah user sudah login dan rolenya 'verifikator_adm' (Panitia)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'verifikator_adm') {
    header("Location: ../acount/login.php");
    exit;
}
require "../config/koneksi.php";

// === AMBIL DATA LENGKAP ===
// Mengambil semua data pendaftar, data siswa, jurusan, dan asal sekolah
// Menggunakan LEFT JOIN agar jika data belum lengkap, baris tetap muncul (tidak hilang)
$data = $conn->query("SELECT p.*, pds.*, j.nama AS jurusan, pas.nama_sekolah 
                      FROM pendaftar p 
                      LEFT JOIN pendaftar_data_siswa pds ON p.id = pds.pendaftar_id 
                      LEFT JOIN jurusan j ON p.jurusan_id = j.id 
                      LEFT JOIN pendaftar_asal_sekolah pas ON p.id = pas.pendaftar_id 
                      ORDER BY p.tanggal_daftar DESC")
             ->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Pendaftar - Panitia PPDB</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">

    <style>
        /* --- STYLE KHAS PANITIA (INDIGO) --- */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #ecf0f5; overflow-x: hidden; }
        
        /* SIDEBAR */
        .sidebar { width: 250px; height: 100vh; background-color: #283593; position: fixed; top: 0; left: 0; z-index: 1000; transition: 0.3s; }
        .sidebar-header { background-color: #1a237e; padding: 15px; color: white; text-align: center; font-weight: bold; font-size: 1.2rem; }
        .user-panel { padding: 20px; background-color: #1a237e; color: white; display: flex; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .user-panel img { width: 45px; height: 45px; border-radius: 50%; margin-right: 15px; border: 2px solid #9fa8da; }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #c5cae9; }
        
        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li { border-left: 3px solid transparent; }
        .sidebar-menu li a { color: #c5cae9; display: block; padding: 12px 15px; text-decoration: none; border-bottom: 1px solid rgba(255,255,255,0.05); transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { background-color: #303f9f; color: white; border-left-color: #ffca28; }
        .sidebar-menu i { width: 25px; }

        /* CONTENT */
        .main-content { margin-left: 250px; padding: 25px; transition: 0.3s; }
        .page-title { font-size: 1.5rem; font-weight: 600; color: #333; margin-bottom: 20px; }

        /* BOX STYLE */
        .box { background: white; border-top: 3px solid #283593; border-radius: 3px; box-shadow: 0 1px 1px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .box-header { padding: 15px; border-bottom: 1px solid #f4f4f4; display: flex; justify-content: space-between; align-items: center; }
        .box-title { font-size: 18px; margin: 0; font-weight: 600; color: #444; }

        /* MODAL STYLE */
        .modal-header { background-color: #283593; color: white; }
        .btn-close-white { filter: invert(1); }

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
            <p><?= htmlspecialchars(substr($_SESSION['nama'], 0, 15)) ?></p>
            <span><i class="fas fa-circle text-success"></i> Online</span>
        </div>
    </div>
    <ul class="sidebar-menu">
        <li><a href="verifikasi.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="verifikasi_panitia.php"><i class="fas fa-clipboard-check"></i> Verifikasi Berkas</a></li>
        <li class="active"><a href="list_pendaftaran.php"><i class="fas fa-list"></i> List Pendaftar</a></li>
        
        <li class="header" style="padding:10px 15px; color:#c5cae9; font-size:12px; background:#1a237e; font-weight:bold; margin-top:10px;">LAINNYA</li>
        <li><a href="profil.php"><i class="fas fa-user-cog"></i> Pengaturan Akun</a></li>
        <li><a href="../acount/logout.php" class="text-warning"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="page-title">Semua Data Pendaftar</div>

    <div class="box">
        <div class="box-header">
            <h3 class="box-title"><i class="fas fa-users me-2"></i> Database Siswa</h3>
            <input type="text" id="searchInput" class="form-control" style="width: 250px; border-radius: 20px;" placeholder="Cari Nama atau NISN...">
        </div>
        
        <div class="box-body table-responsive">
            <table class="table table-striped table-hover align-middle" id="tableData">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Nama Siswa</th>
                        <th>NISN</th>
                        <th>Asal Sekolah</th>
                        <th>Jurusan</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($data)): ?>
                        <tr><td colspan="6" class="text-center p-4">Belum ada data pendaftar.</td></tr>
                    <?php else: ?>
                        <?php foreach($data as $row): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-secondary"><?= htmlspecialchars($row['nama'] ?? 'Belum Diisi') ?></td>
                            <td><?= htmlspecialchars($row['nisn'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['nama_sekolah'] ?? '-') ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['jurusan'] ?? '-') ?></span></td>
                            <td>
                                <?php 
                                    $status = $row['status'] ?? '';
                                    if($status=='SUBMIT') echo '<span class="badge bg-warning text-dark">Menunggu Verifikasi</span>';
                                    elseif($status=='ADM_PASS') echo '<span class="badge bg-success">Lulus Administrasi</span>';
                                    elseif($status=='ADM_REJECT') echo '<span class="badge bg-danger">Ditolak</span>';
                                    else echo '<span class="badge bg-secondary">'.$status.'</span>';
                                ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal<?= $row['id'] ?>">
                                    <i class="fas fa-info-circle me-1"></i> Detail
                                </button>
                            </td>
                        </tr>

                        <div class="modal fade" id="modal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="fas fa-id-card me-2"></i> Detail Pendaftar</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="text-center mb-3">
                                            <?php if(!empty($row['foto'])): ?>
                                                <img src="../uploads/<?= $row['foto'] ?>" class="rounded-circle shadow-sm" style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #eee;">
                                            <?php else: ?>
                                                <div class="rounded-circle bg-light d-flex justify-content-center align-items-center mx-auto" style="width: 100px; height: 100px; border: 3px solid #eee;">
                                                    <i class="fas fa-user text-secondary fa-3x"></i>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <h5 class="mt-2 fw-bold"><?= htmlspecialchars($row['nama'] ?? '-') ?></h5>
                                            <p class="text-muted small mb-0"><?= htmlspecialchars($row['nisn'] ?? '-') ?></p>
                                        </div>
                                        
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span class="fw-bold text-muted">Tempat, Tgl Lahir</span>
                                                <span>
                                                    <?= htmlspecialchars($row['tmp_lahir'] ?? '-') ?>, 
                                                    <?= !empty($row['tgl_lahir']) ? date('d-m-Y', strtotime($row['tgl_lahir'])) : '-' ?>
                                                </span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span class="fw-bold text-muted">Jenis Kelamin</span>
                                                <span><?= (isset($row['jk']) && $row['jk']=='L') ? 'Laki-laki' : 'Perempuan' ?></span>
                                            </li>
                                            <li class="list-group-item">
                                                <span class="fw-bold text-muted d-block mb-1">Alamat</span>
                                                <span><?= htmlspecialchars($row['alamat'] ?? '-') ?></span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span class="fw-bold text-muted">Asal Sekolah</span>
                                                <span><?= htmlspecialchars($row['nama_sekolah'] ?? '-') ?></span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span class="fw-bold text-muted">Jurusan Pilihan</span>
                                                <span class="badge bg-primary"><?= htmlspecialchars($row['jurusan'] ?? '-') ?></span>
                                            </li>
                                            
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span class="fw-bold text-muted">Nilai Rata-rata</span>
                                                <span class="fw-bold text-dark">
                                                    <?= htmlspecialchars($row['nilai_rata'] ?? '0') ?>
                                                </span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <span class="fw-bold text-muted">Status Saat Ini</span>
                                                <?php 
                                                    $st = $row['status'] ?? '';
                                                    if($st=='SUBMIT') echo '<span class="badge bg-warning text-dark">Menunggu Verifikasi</span>';
                                                    elseif($st=='ADM_PASS') echo '<span class="badge bg-success">Lulus Administrasi</span>';
                                                    elseif($st=='ADM_REJECT') echo '<span class="badge bg-danger">Ditolak</span>';
                                                    else echo '<span class="badge bg-secondary">'.$st.'</span>';
                                                ?>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Fitur Pencarian Tabel
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#tableData tbody tr');
        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
</script>

</body>
</html>