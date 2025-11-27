<?php
/**
 * File: koneksi.php
 * Konfigurasi koneksi ke Database MySQL/MariaDB.
 * Menggunakan object-oriented style (bukan procedural) untuk kemudahan.
 */

$servername = "localhost";
$username   = "root"; 
$password   = ""; // Ganti dengan password database Anda jika ada
$database   = "ppdb"; // Nama database yang baru Anda buat

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $database);

// Mengecek koneksi
if ($conn->connect_error) {
    // Menghentikan eksekusi dan menampilkan pesan error jika koneksi gagal
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Mengatur charset koneksi menjadi utf8mb4 (sesuai skema SQL)
$conn->set_charset("utf8mb4");

// Opsi: Anda dapat menambahkan session_start() di sini
// session_start();
?>