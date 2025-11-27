<?php
require "config/koneksi.php";

$user_id        = $_POST['user_id'];
$gelombang_id   = $_POST['gelombang_id'];
$jurusan_id     = $_POST['jurusan_id'];

$no_pendaftaran = "REG-" . time(); 

$sql = "INSERT INTO pendaftar (user_id, tanggal_daftar, no_pendaftaran, gelombang_id, jurusan_id, status)
        VALUES ('$user_id', NOW(), '$no_pendaftaran', '$gelombang_id', '$jurusan_id', 'SUBMIT')";

if ($conn->query($sql) === TRUE) {
    echo "Pendaftaran berhasil!";
} else {
    echo "Error: " . $conn->error;
}
?>