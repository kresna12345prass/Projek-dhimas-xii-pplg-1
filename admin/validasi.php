<?php
session_start();

// === 1. AUTH GUARD ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../acount/login.php");
    exit;
}

require "../config/koneksi.php";
$pesan_notif = "";

// === 2. LOGIKA AKSI (UPDATE STATUS) ===
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pendaftar_id'])) {
    $id = $_POST['pendaftar_id'];
    $status_baru = "";
    $alert_class = "";
    $pesan_teks = "";

    // Tentukan status berdasarkan tombol yang diklik
    if (isset($_POST['set_lulus'])) {
        $status_baru = 'LULUS';
        $alert_class = 'success';
        $pesan_teks = 'Siswa dinyatakan <strong>LULUS</strong>.';
    } elseif (isset($_POST['set_gagal'])) {
        $status_baru = 'TIDAK_LULUS';
        $alert_class = 'danger';
        $pesan_teks = 'Siswa dinyatakan <strong>TIDAK LULUS</strong>.';
    }

    // Eksekusi Update
    if ($status_baru) {
        $stmt = $conn->prepare("UPDATE pendaftar SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status_baru, $id);
        
        if ($stmt->execute()) {
            $pesan_notif = "<div class='alert alert-$alert_class alert-dismissible fade show'>
                                <i class='fas fa-info-circle me-2'></i> $pesan_teks
                                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                            </div>";
        } else {
            $pesan_notif = "<div class='alert alert-warning'>Gagal mengupdate database.</div>";
        }
        $stmt->close();
    }
}

// === 3. STATISTIK ===
$stat_pending = $conn->query("SELECT COUNT(id) as total FROM pendaftar WHERE status='ADM_PASS' OR status='SUBMIT'")->fetch_assoc()['total'];
$stat_lulus   = $conn->query("SELECT COUNT(id) as total FROM pendaftar WHERE status='LULUS'")->fetch_assoc()['total'];
$stat_gagal   = $conn->query("SELECT COUNT(id) as total FROM pendaftar WHERE status='TIDAK_LULUS'")->fetch_assoc()['total'];

// === 4. AMBIL DATA SISWA ===
// Query diurutkan agar yang butuh aksi (SUBMIT/ADM_PASS) ada di paling atas
$query = "SELECT p.id, p.status, p.tanggal_daftar, pds.*, j.nama AS jurusan, pas.nama_sekolah, pas.nilai_rata 
          FROM pendaftar p 
          JOIN pendaftar_data_siswa pds ON p.id = pds.pendaftar_id 
          JOIN jurusan j ON p.jurusan_id = j.id 
          LEFT JOIN pendaftar_asal_sekolah pas ON p.id = pas.pendaftar_id
          ORDER BY CASE 
            WHEN p.status = 'ADM_PASS' THEN 1 
            WHEN p.status = 'SUBMIT' THEN 2 
            ELSE 3 
          END, p.tanggal_daftar DESC";
$data_siswa = $conn->query($query)->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Validasi Final - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #ecf0f5; margin: 0; }
        .sidebar { width: 250px; height: 100vh; background-color: #222d32; position: fixed; top: 0; left: 0; z-index: 1000; }
        .sidebar-header { background-color: #367fa9; padding: 15px; color: white; text-align: center; font-weight: bold; font-size: 1.2rem; }
        .user-panel { padding: 20px; background-color: #1a2226; color: white; display: flex; align-items: center; border-bottom: 1px solid #4b646f; }
        .user-panel img { width: 45px; height: 45px; border-radius: 50%; margin-right: 15px; border: 2px solid #3c8dbc; }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #b8c7ce; }
        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li.header { color: #4b646f; background: #1a2226; padding: 10px 25px 10px 15px; font-size: 12px; text-transform: uppercase; }
        .sidebar-menu li a { color: #b8c7ce; display: block; padding: 12px 15px; text-decoration: none; border-left: 3px solid transparent; transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { background-color: #1e282c; color: white; border-left-color: #3c8dbc; }
        .main-content { margin-left: 250px; padding: 25px; }
        .box { background: white; border-top: 3px solid #3c8dbc; border-radius: 3px; box-shadow: 0 1px 1px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .box-header { padding: 15px; border-bottom: 1px solid #f4f4f4; display: flex; justify-content: space-between; align-items: center; }
        .search-box input { border-radius: 20px; padding: 5px 15px; border: 1px solid #ccc; width: 250px; }
        .small-box { border-radius: 2px; position: relative; display: block; margin-bottom: 20px; box-shadow: 0 1px 1px rgba(0,0,0,0.1); color: #fff; overflow: hidden; }
        .small-box > .inner { padding: 15px; }
        .small-box h3 { font-size: 28px; font-weight: bold; margin: 0 0 5px 0; }
        .small-box p { font-size: 14px; margin: 0; }
        .small-box .icon { position: absolute; top: -5px; right: 10px; z-index: 0; font-size: 70px; color: rgba(0,0,0,0.15); }
        .bg-warning { background-color: #f39c12 !important; color: white !important; }
        .bg-success { background-color: #00a65a !important; }
        .bg-danger { background-color: #dd4b39 !important; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header"><i class="fas fa-school me-2"></i> ADMIN PANEL</div>
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random&color=fff" alt="User">
        <div class="user-info"><p><?= substr($_SESSION['nama'], 0, 15) ?></p><span><i class="fas fa-circle text-success"></i> Online</span></div>
    </div>
    <ul class="sidebar-menu">
        <li class="header">MENU UTAMA</li>
        <li><a href="index.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
        <li class="active"><a href="validasi.php"><i class="fas fa-check-double me-2"></i> Validasi Final</a></li>
        <li><a href="data_master.php"><i class="fas fa-database me-2"></i> Data Master</a></li>
        <li><a href="data_users.php"><i class="fas fa-users-cog me-2"></i> Data Users</a></li>
        <li class="header">LAPORAN</li>
        <li><a href="rekap_keuangan.php"><i class="fas fa-file-invoice-dollar me-2"></i> Rekap Keuangan</a></li>
        <li><a href="rekap_wilayah.php"><i class="fas fa-map-marked-alt me-2"></i> Sebaran Wilayah</a></li>
        <li class="header">LAINNYA</li>
        <li><a href="../admin/profil.php"><i class="fas fa-user-edit"></i> <span>Edit Profil</span></a></li>
        <li><a href="../acount/logout.php" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <h3 class="fw-bold mb-4">Validasi Kelulusan</h3>
    <?= $pesan_notif ?>

    <div class="row">
        <div class="col-md-4"><div class="small-box bg-warning"><div class="inner"><h3><?= $stat_pending ?></h3><p>Siap Divalidasi</p></div><div class="icon"><i class="fas fa-hourglass-half"></i></div></div></div>
        <div class="col-md-4"><div class="small-box bg-success"><div class="inner"><h3><?= $stat_lulus ?></h3><p>Siswa Lulus</p></div><div class="icon"><i class="fas fa-check"></i></div></div></div>
        <div class="col-md-4"><div class="small-box bg-danger"><div class="inner"><h3><?= $stat_gagal ?></h3><p>Tidak Lulus</p></div><div class="icon"><i class="fas fa-times"></i></div></div></div>
    </div>

    <div class="box">
        <div class="box-header">
            <h5 class="m-0 fw-bold"><i class="fas fa-user-graduate me-2"></i> Data Seleksi Siswa</h5>
            <div class="search-box"><input type="text" id="searchInput" placeholder="Cari Nama / NISN..."></div>
        </div>
        
        <div class="box-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle" id="tableSiswa">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nama Siswa</th>
                            <th>Jurusan</th>
                            <th>Asal Sekolah</th>
                            <th>Nilai</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi Final</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($data_siswa)): ?>
                            <tr><td colspan="6" class="text-center py-4 text-muted">Data tidak ditemukan.</td></tr>
                        <?php else: ?>
                            <?php foreach($data_siswa as $row): ?>
                            <tr>
                                <td class="ps-4 fw-bold"><?= htmlspecialchars($row['nama']) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['jurusan']) ?></span></td>
                                <td><?= htmlspecialchars($row['nama_sekolah']) ?></td>
                                <td class="fw-bold text-primary"><?= $row['nilai_rata'] ?></td>
                                <td class="text-center">
                                    <?php 
                                        if($row['status']=='LULUS') echo '<span class="badge bg-success">LULUS</span>';
                                        elseif($row['status']=='TIDAK_LULUS') echo '<span class="badge bg-danger">GAGAL</span>';
                                        elseif($row['status']=='ADM_PASS') echo '<span class="badge bg-info">Lolos Berkas</span>';
                                        elseif($row['status']=='ADM_REJECT') echo '<span class="badge bg-secondary">Berkas Ditolak</span>';
                                        else echo '<span class="badge bg-warning text-dark">Proses</span>';
                                    ?>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#detail<?= $row['id'] ?>" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    <?php if($row['status'] != 'ADM_REJECT'): ?>
                                        <div class="btn-group ms-1">
                                            <form method="POST" onsubmit="return confirm('Yakin meluluskan siswa ini?');" style="display:inline;">
                                                <input type="hidden" name="pendaftar_id" value="<?= $row['id'] ?>">
                                                <button type="submit" name="set_lulus" class="btn btn-sm btn-success" title="Set Lulus"><i class="fas fa-check"></i></button>
                                            </form>
                                            <form method="POST" onsubmit="return confirm('Yakin menggagalkan siswa ini?');" style="display:inline;">
                                                <input type="hidden" name="pendaftar_id" value="<?= $row['id'] ?>">
                                                <button type="submit" name="set_gagal" class="btn btn-sm btn-danger" title="Set Gagal"><i class="fas fa-times"></i></button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <div class="modal fade" id="detail<?= $row['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title">Detail Calon Siswa</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <ul class="list-group list-group-flush mb-3">
                                                <li class="list-group-item"><strong>Nama:</strong> <?= htmlspecialchars($row['nama']) ?></li>
                                                <li class="list-group-item"><strong>NISN:</strong> <?= htmlspecialchars($row['nisn']) ?></li>
                                                <li class="list-group-item"><strong>TTL:</strong> <?= htmlspecialchars($row['tmp_lahir']) ?>, <?= date('d-m-Y', strtotime($row['tgl_lahir'])) ?></li>
                                                <li class="list-group-item"><strong>Sekolah Asal:</strong> <?= htmlspecialchars($row['nama_sekolah']) ?></li>
                                                <li class="list-group-item"><strong>Nilai Rapor:</strong> <span class="badge bg-primary"><?= $row['nilai_rata'] ?></span></li>
                                            </ul>
                                            <div class="alert alert-secondary border-0">
                                                <strong><i class="fas fa-folder-open me-2"></i> Berkas Lampiran:</strong>
                                                <div class="mt-2">
                                                    <?php
                                                    $files = $conn->query("SELECT * FROM pendaftar_berkas WHERE pendaftar_id='" . $row['id'] . "'");
                                                    if ($files->num_rows > 0) {
                                                        while($f = $files->fetch_assoc()) {
                                                            echo '<a href="../' . $f['url'] . '" target="_blank" class="btn btn-sm btn-outline-dark me-1 mb-1"><i class="fas fa-file-alt me-1"></i> ' . htmlspecialchars($f['jenis']) . '</a>';
                                                        }
                                                    } else { echo '<span class="text-muted small">Tidak ada berkas.</span>'; }
                                                    ?>
                                                </div>
                                            </div>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tableSiswa tbody tr');
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

</body>
</html>