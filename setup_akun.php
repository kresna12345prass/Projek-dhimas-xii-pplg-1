<?php
require "config/koneksi.php";

// ===========================================================
// 1. TENTUKAN PASSWORD YANG ANDA INGINKAN DI SINI
// ===========================================================
$password_anda = ""; // <--- GANTI INI DENGAN PASSWORD PILIHAN ANDA


// ===========================================================
// 2. PROSES PEMBUATAN AKUN (JANGAN UBAH DI BAWAH INI)
// ===========================================================

// Enkripsi password agar aman
$password_hash = password_hash($password_anda, PASSWORD_DEFAULT);

// Daftar Akun yang akan dibuat
$akun = [
    // Nama, Email, Role
    ['Administrator',  'admin@sekolah.id',    'admin'],
    ['Panitia PPDB',   'panitia@sekolah.id',  'verifikator_adm'],
    ['Staf Keuangan',  'keuangan@sekolah.id', 'keuangan'],
    ['Kepala Sekolah', 'kepsek@sekolah.id',   'kepsek']
];

echo "<h3>Membuat Akun Sistem...</h3>";
echo "Password yang di-set untuk semua akun adalah: <b>" . htmlspecialchars($password_anda) . "</b><br><hr>";

foreach ($akun as $a) {
    $nama  = $a[0];
    $email = $a[1];
    $role  = $a[2];

    // Cek dulu apakah email sudah ada?
    $cek = $conn->query("SELECT id FROM pengguna WHERE email = '$email'");
    
    if ($cek->num_rows > 0) {
        // Jika sudah ada, UPDATE password-nya saja
        $conn->query("UPDATE pengguna SET password_hash = '$password_hash' WHERE email = '$email'");
        echo "<div style='color:blue'>[UPDATE] Password untuk <b>$role</b> ($email) berhasil diubah.</div>";
    } else {
        // Jika belum ada, INSERT baru
        $stmt = $conn->prepare("INSERT INTO pengguna (nama, email, password_hash, role, aktif) VALUES (?, ?, ?, ?, 1)");
        $stmt->bind_param("ssss", $nama, $email, $password_hash, $role);
        $stmt->execute();
        echo "<div style='color:green'>[BARU] Akun <b>$role</b> berhasil dibuat.</div>";
    }
}

echo "<hr><h4>Selesai! Silakan <a href='acount/login.php'>Login Disini</a> menggunakan password baru Anda.</h4>";
?>