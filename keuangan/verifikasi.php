<?php
session_start();

// === AUTH GUARD ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'keuangan') {
    header("Location: ../acount/login.php");
    exit;
}
require "../config/koneksi.php";

$pesan = "";

// === LOGIKA UPDATE STATUS (TERIMA / TOLAK) ===
if (isset($_POST['aksi'])) {
    $id = $_POST['id_bayar'];
    $status = ($_POST['aksi'] == 'terima') ? 'DITERIMA' : 'DITOLAK';
    
    // Update status pembayaran
    $conn->query("UPDATE pembayaran SET status='$status' WHERE id='$id'");
    
    $pesan = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                <i class='fas fa-check-circle me-2'></i> Status pembayaran berhasil diperbarui!
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
}

// === AMBIL DATA PEMBAYARAN PENDING ===
$data = $conn->query("SELECT pb.*, pds.nama, pds.nisn, j.nama as jurusan 
                      FROM pembayaran pb 
                      JOIN pendaftar p ON pb.pendaftar_id = p.id 
                      JOIN pendaftar_data_siswa pds ON p.id = pds.pendaftar_id 
                      JOIN jurusan j ON p.jurusan_id = j.id 
                      WHERE pb.status = 'PENDING' 
                      ORDER BY pb.created_at ASC")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Pembayaran - Keuangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">
    
    <style>
        /* === STYLE KONSISTEN DENGAN PEMBAYARAN.PHP === */
        body { font-family: 'Segoe UI', sans-serif; background: #ecf0f5; margin: 0; }
        
        /* Sidebar Hijau Tua */
        .sidebar { width: 250px; height: 100vh; background: #004d40; position: fixed; top: 0; left: 0; z-index: 1000; }
        .sidebar-header { background: #00332a; padding: 15px; color: white; text-align: center; font-weight: bold; font-size: 1.2rem; }
        
        .user-panel { padding: 20px; background: #00332a; color: white; display: flex; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .user-panel img { width: 45px; height: 45px; border-radius: 50%; margin-right: 15px; border: 2px solid #80cbc4; }
        .user-info p { margin: 0; font-weight: 600; }
        .user-info span { font-size: 0.8rem; color: #b2dfdb; }

        .sidebar-menu { padding: 0; list-style: none; margin-top: 10px; }
        .sidebar-menu li a { color: #b2dfdb; display: block; padding: 12px 15px; text-decoration: none; border-left: 3px solid transparent; transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { background: #00695c; color: white; border-left-color: #ffca28; }

        /* Content */
        .main-content { margin-left: 250px; padding: 25px; }
        
        /* Box Style */
        .box { background: white; border-top: 3px solid #004d40; border-radius: 3px; box-shadow: 0 1px 1px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .box-header { padding: 15px; border-bottom: 1px solid #f4f4f4; display: flex; justify-content: space-between; align-items: center; }
        
        /* Search Box */
        .search-box input { border-radius: 20px; padding: 5px 15px; border: 1px solid #ccc; width: 250px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header"><i class="fas fa-school me-2"></i> KEUANGAN</div>
    
    <div class="user-panel">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=random&color=fff" alt="User">
        <div class="user-info">
            <p><?= htmlspecialchars(substr($_SESSION['nama'], 0, 15)) ?></p>
            <span><i class="fas fa-circle text-success"></i> Online</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li><a href="pembayaran.php"><i class=""></i> Dashboard</a></li>
        <li><a href="verifikasi.php"><i class=""></i> Verifikasi Bayar</a></li>
        <li><a href="data.php"><i class=""></i> Data Transaksi</a></li>
        <li><a href="rekap.php"><i class=""></i> Laporan</a></li>
        <li><a href="profil.php"><i class=""></i> Profil</a></li>
        <li><a href="../acount/logout.php" class="text-warning"><i class=""></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <h3 class="fw-bold mb-4">Verifikasi Pembayaran Masuk</h3>
    <?= $pesan ?>

    <div class="box">
        <div class="box-header">
            <h5 class="m-0 fw-bold"><i class="fas fa-list-ul me-2"></i> Antrean Konfirmasi (Pending)</h5>
            
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Cari Nama / NISN...">
            </div>
        </div>
        
        <div class="box-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle" id="tableVerif">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nama Siswa</th>
                            <th>Jurusan</th>
                            <th>Tanggal Upload</th>
                            <th>Jumlah</th>
                            <th class="text-center">Bukti</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($data)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-check-circle fa-2x mb-3 d-block text-success"></i>
                                    Tidak ada pembayaran yang perlu diverifikasi saat ini.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($data as $row): ?>
                            <tr>
                                <td class="ps-4 fw-bold"><?= htmlspecialchars($row['nama']) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['jurusan']) ?></span></td>
                                <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                                <td class="fw-bold text-success">Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <a href="../uploads/bukti/<?= htmlspecialchars($row['bukti_bayar']) ?>" target="_blank" class="btn btn-sm btn-info text-white" title="Lihat Bukti">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                                <td class="text-center">
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Konfirmasi tindakan ini?');">
                                        <input type="hidden" name="id_bayar" value="<?= $row['id'] ?>">
                                        
                                        <button type="submit" name="aksi" value="terima" class="btn btn-sm btn-success" title="Terima Pembayaran">
                                            <i class="fas fa-check"></i> Terima
                                        </button>
                                        
                                        <button type="submit" name="aksi" value="tolak" class="btn btn-sm btn-danger" title="Tolak Pembayaran">
                                            <i class="fas fa-times"></i> Tolak
                                        </button>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Script Pencarian Real-time
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tableVerif tbody tr');
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

</body>
</html>