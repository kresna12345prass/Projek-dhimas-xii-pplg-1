<?php
session_start();
require_once "../config/koneksi.php";

// Cek Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pendaftar') {
    die("Akses ditolak.");
}

$user_id = $_SESSION['user_id'];

// Ambil Data
$query = "SELECT p.*, j.nama AS jurusan, pds.*, pas.nama_sekolah 
          FROM pendaftar p 
          LEFT JOIN jurusan j ON p.jurusan_id = j.id 
          LEFT JOIN pendaftar_data_siswa pds ON p.id = pds.pendaftar_id 
          LEFT JOIN pendaftar_asal_sekolah pas ON p.id = pas.pendaftar_id
          WHERE p.user_id = '$user_id'";
$res = $conn->query($query);
$data = $res->fetch_assoc();

// Validasi: Hanya bisa cetak jika status LULUS
if (!$data || $data['status'] != 'LULUS') {
    echo "<script>alert('Dokumen ini hanya tersedia bagi siswa yang dinyatakan LULUS.'); window.location='../acount/profil.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Surat Kelulusan - <?= htmlspecialchars($data['nama']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">
    <link rel="icon" type="image/png" href="../img/logo SMK.png">
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 12pt; }
        .kertas { width: 210mm; margin: 20px auto; padding: 20mm; border: 1px solid #eee; }
        .kop { text-align: center; border-bottom: 3px double black; padding-bottom: 10px; margin-bottom: 30px; display: flex; align-items: center; justify-content: center; }
        .kop img { width: 80px; margin-right: 20px; }
        .judul { text-align: center; text-transform: uppercase; font-weight: bold; text-decoration: underline; font-size: 14pt; margin-bottom: 30px; }
        table { width: 100%; margin-bottom: 20px; }
        td { padding: 5px; vertical-align: top; }
        .status-box { border: 2px solid black; padding: 10px; text-align: center; font-weight: bold; font-size: 16pt; margin: 20px 0; text-transform: uppercase; }
        .ttd { float: right; text-align: center; margin-top: 50px; width: 250px; }
        @media print { .kertas { border: none; margin: 0; } .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">

    <div class="kertas">
        <div class="kop">
            <img src="../img/logo SMK.png" alt="Logo">
            <div>
                <h3 style="margin:0">SMK BAKTI NUSANTARA 666</h3>
                <p style="margin:0">Jl. Percobaan No. 65, Cileunyi, Bandung, Jawa Barat</p>
            </div>
        </div>

        <div class="judul">SURAT KETERANGAN LULUS</div>

        <p>Panitia PPDB SMK Bakti Nusantara 666 menerangkan bahwa:</p>

        <table>
            <tr><td width="150">No. Pendaftaran</td><td>: <b><?= $data['no_pendaftaran'] ?></b></td></tr>
            <tr><td>Nama Lengkap</td><td>: <?= strtoupper($data['nama']) ?></td></tr>
            <tr><td>NISN</td><td>: <?= $data['nisn'] ?></td></tr>
            <tr><td>Asal Sekolah</td><td>: <?= $data['nama_sekolah'] ?></td></tr>
            <tr><td>Jurusan</td><td>: <?= $data['jurusan'] ?></td></tr>
        </table>

        <p>Berdasarkan hasil seleksi, dinyatakan:</p>

        <div class="status-box">LULUS / DITERIMA</div>

        <p>Demikian surat keterangan ini dibuat untuk digunakan sebagai syarat daftar ulang.</p>

        <div class="ttd">
            <p>Bandung, <?= date('d F Y') ?></p>
            <p>Kepala Sekolah,</p>
            <br><br><br>
            <p style="font-weight:bold; text-decoration:underline;">Deni Danis Suara, ST., M.Kom</p>
        </div>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <a href="profil.php" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Kembali</a>
    </div>

</body>
</html>