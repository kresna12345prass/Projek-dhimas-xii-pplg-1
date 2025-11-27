<?php
session_start();

// === AUTH GUARD ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../acount/login.php");
    exit;
}

require "../config/koneksi.php";

// === PENGAMBILAN DATA ===
// Note: Kita ambil kolom 'id' di setiap query agar fitur Edit berfungsi

// 1. Data Jurusan (Biasanya sedikit, jadi aman tanpa limit)
$query_jurusan = $conn->query("SELECT id, kode, nama, kuota FROM jurusan ORDER BY nama ASC");
$data_jurusan = $query_jurusan ? $query_jurusan->fetch_all(MYSQLI_ASSOC) : [];

// 2. Data Gelombang (Diurutkan dari yang terbaru)
$query_gelombang = $conn->query("SELECT id, nama, tahun, tgl_mulai, tgl_selesai, biaya_daftar, aktif 
                                FROM gelombang ORDER BY tgl_mulai DESC");
$data_gelombang = $query_gelombang ? $query_gelombang->fetch_all(MYSQLI_ASSOC) : [];

// 3. Data Wilayah (PENTING: LIMIT 100 agar tidak lemot saat loading)
// Data wilayah Indonesia bisa ribuan baris, jadi kita batasi tampilannya.
$query_wilayah = $conn->query("SELECT id, kecamatan, kabupaten, provinsi 
                              FROM wilayah ORDER BY id DESC LIMIT 100");
$data_wilayah = $query_wilayah ? $query_wilayah->fetch_all(MYSQLI_ASSOC) : [];

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master - Admin PPDB</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Logo -->
    <link rel="icon" type="image/png" href="../img/logo SMK.png">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ecf0f5;
            margin: 0;
            overflow-x: hidden;
        }

        /* SIDEBAR (Sama dengan Dashboard) */
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #222d32;
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: all 0.3s;
        }
        .sidebar-header {
            background-color: #367fa9;
            padding: 15px;
            color: white;
            text-align: center;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .user-panel {
            padding: 20px;
            background-color: #1a2226;
            color: white;
            display: flex;
            align-items: center;
            border-bottom: 1px solid #4b646f;
        }
        .user-panel img {
            width: 45px; height: 45px; border-radius: 50%; margin-right: 15px; border: 2px solid #3c8dbc;
        }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #b8c7ce; }
        
        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li.header {
            color: #4b646f; background: #1a2226; padding: 10px 25px 10px 15px;
            font-size: 12px; text-transform: uppercase; letter-spacing: 1px;
        }
        .sidebar-menu li a {
            color: #b8c7ce; text-decoration: none; display: block; padding: 12px 15px;
            font-size: 0.95rem; border-left: 3px solid transparent;
            transition: all 0.3s;
        }
        .sidebar-menu li a:hover, .sidebar-menu li.active a {
            background-color: #1e282c; color: white; border-left-color: #3c8dbc;
        }
        .sidebar-menu i { width: 25px; text-align: center; }

        /* MAIN CONTENT */
        .main-content { margin-left: 250px; padding: 25px; }

        /* BOX STYLE */
        .box {
            background: #fff; border-top: 3px solid #d2d6de; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 3px; 
            margin-bottom: 20px;
        }
        .box.box-primary { border-top-color: #3c8dbc; }
        .box.box-success { border-top-color: #00a65a; }
        .box.box-warning { border-top-color: #f39c12; }
        
        .box-header {
            color: #333; padding: 15px; border-bottom: 1px solid #f4f4f4;
            display: flex; justify-content: space-between; align-items: center;
        }
        .box-title { font-size: 18px; margin: 0; font-weight: 600; }
        
        .table thead th {
            background-color: #222d32; color: white; border: none;
            vertical-align: middle; text-align: center;
        }
        .table tbody td { vertical-align: middle; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-250px); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-school me-2"></i> ADMIN PANEL
    </div>
    
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random" alt="User">
        <div class="user-info">
            <p><?= htmlspecialchars(substr($_SESSION['nama'], 0, 15)) ?></p>
            <span><i class="fas fa-circle text-success" style="font-size: 10px;"></i> Online</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="header">MENU UTAMA</li>
        <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
        <li><a href="validasi.php"><i class="fas fa-check-double"></i> <span>Validasi Final</span></a></li>
        <li class="active"><a href="data_master.php"><i class="fas fa-database"></i> <span>Data Master</span></a></li>
        <li><a href="data_users.php"><i class="fas fa-users-cog"></i> <span>Manajemen User</span></a></li>
        
        <li class="header">LAPORAN</li>
        <li><a href="rekap_keuangan.php"><i class="fas fa-file-invoice-dollar"></i> <span>Rekap Keuangan</span></a></li>
        <li><a href="rekap_wilayah.php"><i class="fas fa-map-marked-alt"></i> <span>Sebaran Wilayah</span></a></li>
        
        <li class="header">LAINNYA</li>
        <li><a href="../admin/profil.php"><i class="fas fa-user-edit"></i> <span>Edit Profil</span></a></li>
        <li><a href="../acount/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
    </ul>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">Data Master</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Data Master</li>
            </ol>
        </nav>
    </div>

    <!-- NOTIFIKASI -->
    <?php if (isset($_SESSION['pesan'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?= $_SESSION['pesan']; unset($_SESSION['pesan']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- 1. DATA JURUSAN -->
    <div class="box box-primary">
        <div class="box-header">
            <h3 class="box-title"><i class="fas fa-graduation-cap me-2 text-primary"></i>Data Jurusan</h3>
        </div>
        <div class="box-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Jurusan</th>
                            <th>Kuota</th>
                            <th width="100" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data_jurusan as $j): ?>
                        <tr>
                            <td class="text-center fw-bold"><?= htmlspecialchars($j["kode"]) ?></td>
                            <td><?= htmlspecialchars($j["nama"]) ?></td>
                            <td class="text-center"><span class="badge bg-info text-dark"><?= htmlspecialchars($j["kuota"]) ?> Siswa</span></td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm btn-edit-jurusan" 
                                    data-id="<?= $j['id'] ?>" 
                                    data-kode="<?= $j['kode'] ?>" 
                                    data-nama="<?= $j['nama'] ?>" 
                                    data-kuota="<?= $j['kuota'] ?>"
                                    data-bs-toggle="modal" data-bs-target="#modalEditJurusan">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 2. DATA GELOMBANG -->
    <div class="box box-success">
        <div class="box-header">
            <h3 class="box-title"><i class="fas fa-calendar-alt me-2 text-success"></i>Data Gelombang PPDB</h3>
        </div>
        <div class="box-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama Gelombang</th>
                            <th>Tahun</th>
                            <th>Periode</th>
                            <th>Biaya</th>
                            <th>Status</th>
                            <th width="100" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data_gelombang as $g): ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($g["nama"]) ?></td>
                            <td class="text-center"><?= htmlspecialchars($g["tahun"]) ?></td>
                            <td>
                                <small class="text-muted"><i class="far fa-clock me-1"></i> <?= date("d M", strtotime($g["tgl_mulai"])) ?> - <?= date("d M Y", strtotime($g["tgl_selesai"])) ?></small>
                            </td>
                            <td>Rp <?= number_format($g["biaya_daftar"], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <?= ($g["aktif"] == 1) ? '<span class="badge bg-success"><i class="fas fa-check me-1"></i> Aktif</span>' : '<span class="badge bg-secondary">Non-Aktif</span>' ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm btn-edit-gelombang"
                                    data-id="<?= $g['id'] ?>"
                                    data-nama="<?= $g['nama'] ?>"
                                    data-tahun="<?= $g['tahun'] ?>"
                                    data-mulai="<?= $g['tgl_mulai'] ?>"
                                    data-selesai="<?= $g['tgl_selesai'] ?>"
                                    data-biaya="<?= $g['biaya_daftar'] ?>"
                                    data-aktif="<?= $g['aktif'] ?>"
                                    data-bs-toggle="modal" data-bs-target="#modalEditGelombang">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 3. DATA WILAYAH -->
    <div class="box box-warning">
        <div class="box-header">
            <h3 class="box-title"><i class="fas fa-map-marked-alt me-2 text-warning"></i>Data Wilayah (100 Terbaru)</h3>
        </div>
        <div class="box-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Kecamatan</th>
                            <th>Kabupaten</th>
                            <th>Provinsi</th>
                            <th width="100" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data_wilayah as $w): ?>
                        <tr>
                            <td><?= htmlspecialchars($w["kecamatan"]) ?></td>
                            <td><?= htmlspecialchars($w["kabupaten"]) ?></td>
                            <td><?= htmlspecialchars($w["provinsi"]) ?></td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm btn-edit-wilayah"
                                    data-id="<?= $w['id'] ?>"
                                    data-kecamatan="<?= $w['kecamatan'] ?>"
                                    data-kabupaten="<?= $w['kabupaten'] ?>"
                                    data-provinsi="<?= $w['provinsi'] ?>"
                                    data-bs-toggle="modal" data-bs-target="#modalEditWilayah">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- MODAL EDIT JURUSAN -->
<div class="modal fade" id="modalEditJurusan" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="proses_master.php" method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Jurusan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id_jurusan">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kode Jurusan</label>
                        <input type="text" name="kode" id="edit_kode_jurusan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Jurusan</label>
                        <input type="text" name="nama" id="edit_nama_jurusan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kuota Siswa</label>
                        <input type="number" name="kuota" id="edit_kuota_jurusan" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="edit_jurusan" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT GELOMBANG -->
<div class="modal fade" id="modalEditGelombang" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="proses_master.php" method="POST">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Gelombang</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id_gelombang">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Gelombang</label>
                        <input type="text" name="nama" id="edit_nama_gelombang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tahun Ajaran</label>
                        <input type="text" name="tahun" id="edit_tahun_gelombang" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Mulai</label>
                            <input type="date" name="tgl_mulai" id="edit_mulai_gelombang" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Selesai</label>
                            <input type="date" name="tgl_selesai" id="edit_selesai_gelombang" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Biaya Pendaftaran</label>
                        <input type="number" name="biaya_daftar" id="edit_biaya_gelombang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status Aktif</label>
                        <select name="aktif" id="edit_aktif_gelombang" class="form-select">
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="edit_gelombang" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT WILAYAH -->
<div class="modal fade" id="modalEditWilayah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="proses_master.php" method="POST">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Wilayah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id_wilayah">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kecamatan</label>
                        <input type="text" name="kecamatan" id="edit_kecamatan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kabupaten/Kota</label>
                        <input type="text" name="kabupaten" id="edit_kabupaten" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Provinsi</label>
                        <input type="text" name="provinsi" id="edit_provinsi" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="edit_wilayah" class="btn btn-warning">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SCRIPT JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // 1. JS untuk Edit Jurusan
    const btnJurusan = document.querySelectorAll('.btn-edit-jurusan');
    btnJurusan.forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('edit_id_jurusan').value = btn.getAttribute('data-id');
            document.getElementById('edit_kode_jurusan').value = btn.getAttribute('data-kode');
            document.getElementById('edit_nama_jurusan').value = btn.getAttribute('data-nama');
            document.getElementById('edit_kuota_jurusan').value = btn.getAttribute('data-kuota');
        });
    });

    // 2. JS untuk Edit Gelombang
    const btnGelombang = document.querySelectorAll('.btn-edit-gelombang');
    btnGelombang.forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('edit_id_gelombang').value = btn.getAttribute('data-id');
            document.getElementById('edit_nama_gelombang').value = btn.getAttribute('data-nama');
            document.getElementById('edit_tahun_gelombang').value = btn.getAttribute('data-tahun');
            document.getElementById('edit_mulai_gelombang').value = btn.getAttribute('data-mulai');
            document.getElementById('edit_selesai_gelombang').value = btn.getAttribute('data-selesai');
            document.getElementById('edit_biaya_gelombang').value = btn.getAttribute('data-biaya');
            document.getElementById('edit_aktif_gelombang').value = btn.getAttribute('data-aktif');
        });
    });

    // 3. JS untuk Edit Wilayah
    const btnWilayah = document.querySelectorAll('.btn-edit-wilayah');
    btnWilayah.forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('edit_id_wilayah').value = btn.getAttribute('data-id');
            document.getElementById('edit_kecamatan').value = btn.getAttribute('data-kecamatan');
            document.getElementById('edit_kabupaten').value = btn.getAttribute('data-kabupaten');
            document.getElementById('edit_provinsi').value = btn.getAttribute('data-provinsi');
        });
    });
</script>

</body>
</html>