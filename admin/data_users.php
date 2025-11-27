<?php
session_start();

// === AUTH GUARD ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../acount/login.php");
    exit;
}

require "../config/koneksi.php";

$pesan_notif = "";

// === LOGIKA HAPUS USER ===
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hapus_user'])) {
    $user_id_to_delete = $_POST['user_id_to_delete'];

    if ($user_id_to_delete == $_SESSION['user_id']) {
        $pesan_notif = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                            <i class='fas fa-exclamation-triangle me-2'></i> Gagal! Tidak bisa menghapus akun sendiri.
                            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                        </div>";
    } else {
        $stmt = $conn->prepare("DELETE FROM pengguna WHERE id = ?");
        $stmt->bind_param("i", $user_id_to_delete);
        if ($stmt->execute()) {
            $pesan_notif = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                                <i class='fas fa-check-circle me-2'></i> User berhasil dihapus.
                                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                            </div>";
        }
        $stmt->close();
    }
}

// === AMBIL DATA USER ===
$query_result = $conn->query("SELECT id, nama, email, role, aktif FROM pengguna WHERE role != 'pendaftar' ORDER BY role, nama ASC");
$data_users = $query_result->fetch_all(MYSQLI_ASSOC);
$total_users = count($data_users);
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Users - Admin PPDB</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">

    <style>
        /* MENGGUNAKAN STYLE DARI INDEX.PHP ADMIN AGAR KONSISTEN */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ecf0f5;
            margin: 0;
            overflow-x: hidden;
        }

        /* --- SIDEBAR STYLE --- */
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
            width: 45px; height: 45px; border-radius: 50%; margin-right: 15px;
        }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #b8c7ce; }
        .user-info i { color: #3c763d; margin-right: 3px; }

        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li { border-left: 3px solid transparent; }
        .sidebar-menu li.header {
            color: #4b646f; background: #1a2226; padding: 10px 25px 10px 15px;
            font-size: 12px; text-transform: uppercase;
        }
        .sidebar-menu li a {
            color: #b8c7ce; text-decoration: none; display: block; padding: 12px 15px;
            font-size: 0.95rem; border-bottom: 1px solid rgba(255,255,255,0.02);
            transition: 0.3s;
        }
        .sidebar-menu li a:hover, .sidebar-menu li.active a {
            background-color: #1e282c; color: white; border-left-color: #3c8dbc;
        }
        .sidebar-menu i { width: 25px; }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
        }

        .page-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 20px;
        }
        .page-title { font-size: 1.5rem; font-weight: 600; color: #333; }

        /* --- BOX STYLE (DATA TABLE) --- */
        .box {
            position: relative; border-radius: 3px; background: #ffffff;
            border-top: 3px solid #d2d6de; margin-bottom: 20px; width: 100%;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        .box.box-primary { border-top-color: #3c8dbc; }
        
        .box-header {
            color: #444; display: block; padding: 15px; position: relative;
            border-bottom: 1px solid #f4f4f4;
            display: flex; justify-content: space-between; align-items: center;
        }
        .box-title { font-size: 18px; margin: 0; font-weight: 600; }
        .box-body { padding: 0; }

        /* SEARCH INPUT */
        .search-container { position: relative; width: 250px; }
        .search-container input { 
            width: 100%; padding: 6px 30px 6px 15px; 
            border-radius: 20px; border: 1px solid #ccc; font-size: 14px;
        }
        .search-container i {
            position: absolute; right: 10px; top: 50%; transform: translateY(-50%); color: #888;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-250px); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-school me-2"></i> ADMIN PANEL
    </div>
    
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random" alt="User Image">
        <div class="user-info">
            <p><?= htmlspecialchars(substr($_SESSION['nama'], 0, 15)) ?></p>
            <span><i class="fas fa-circle"></i> Online</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="header">MENU UTAMA</li>
        <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
        <li><a href="validasi.php"><i class="fas fa-check-double"></i> <span>Validasi Final</span></a></li>
        <li><a href="data_master.php"><i class="fas fa-database"></i> <span>Data Master</span></a></li>
        <li class="active"><a href="data_users.php"><i class="fas fa-users-cog"></i> <span>Manajemen User</span></a></li>
        
        <li class="header">LAPORAN</li>
        <li><a href="rekap_keuangan.php"><i class="fas fa-file-invoice-dollar"></i> <span>Rekap Keuangan</span></a></li>
        <li><a href="rekap_wilayah.php"><i class="fas fa-map-marked-alt"></i> <span>Sebaran Wilayah</span></a></li>
        
        <li class="header">LAINNYA</li>
        <li><a href="../admin/profil.php"><i class="fas fa-user-edit"></i> <span>Edit Profil</span></a></li>
        <li><a href="../acount/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
    </ul>
</div>

<div class="main-content">
    
    <div class="page-header">
        <div class="page-title">Manajemen User Staf</div>
    </div>

    <?= $pesan_notif ?>

    <div class="box box-primary">
       <div class="box-header">
    <h3 class="box-title">Daftar Pengguna (<?= $total_users ?>)</h3>
    
    <div class="d-flex gap-2">
        <a href="../admin/tambah_users.php" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah User
        </a>

        <div class="search-container">
            <input type="text" id="searchInput" placeholder="Cari Nama / Email...">
            <i class="fas fa-search"></i>
        </div>
    </div>
</div>
        </div>
        
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle" id="tableUser">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nama Lengkap</th>
                            <th>Email</th>
                            <th class="text-center">Role</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data_users)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data user.</td></tr>
                        <?php else: ?>
                            <?php foreach ($data_users as $user): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-primary"><?= htmlspecialchars($user["nama"]) ?></td>
                                <td><?= htmlspecialchars($user["email"]) ?></td>
                                <td class="text-center">
                                    <?php 
                                        $role = $user["role"];
                                        $badgeClass = 'bg-secondary';
                                        $roleName = ucfirst($role);

                                        if ($role == 'admin') { $badgeClass = 'bg-danger'; $roleName = 'Administrator'; }
                                        elseif ($role == 'verifikator_adm') { $badgeClass = 'bg-warning text-dark'; $roleName = 'Panitia'; }
                                        elseif ($role == 'keuangan') { $badgeClass = 'bg-success'; $roleName = 'Keuangan'; }
                                        elseif ($role == 'kepsek') { $badgeClass = 'bg-primary'; $roleName = 'Kepala Sekolah'; }
                                        
                                        echo "<span class='badge $badgeClass'>$roleName</span>";
                                    ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($user["aktif"] == 1): ?>
                                        <span class="badge bg-success rounded-pill"><i class="fas fa-check"></i> Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary rounded-pill"><i class="fas fa-ban"></i> Non-Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="../admin/edit_users.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus user <?= htmlspecialchars($user['nama']) ?>?');">
                                            <input type="hidden" name="user_id_to_delete" value="<?= $user['id'] ?>">
                                            <button type="submit" name="hapus_user" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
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
    let rows = document.querySelectorAll('#tableUser tbody tr');
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

</body>
</html>