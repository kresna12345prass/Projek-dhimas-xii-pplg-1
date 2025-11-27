<?php
session_start();
require "../config/koneksi.php"; // Pastikan jalur ini benar

// Cek Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// === 1. EDIT JURUSAN ===
if (isset($_POST['edit_jurusan'])) {
    $id    = $_POST['id'];
    $kode  = $_POST['kode'];
    $nama  = $_POST['nama'];
    $kuota = $_POST['kuota'];

    $stmt = $conn->prepare("UPDATE jurusan SET kode=?, nama=?, kuota=? WHERE id=?");
    $stmt->bind_param("sssi", $kode, $nama, $kuota, $id);

    if ($stmt->execute()) {
        $_SESSION['pesan'] = "Data Jurusan berhasil diupdate.";
    } else {
        $_SESSION['error'] = "Gagal update: " . $conn->error;
    }
    $stmt->close();
    header("Location: data_master.php");
    exit;
}

// === 2. EDIT GELOMBANG ===
if (isset($_POST['edit_gelombang'])) {
    $id           = $_POST['id'];
    $nama         = $_POST['nama'];
    $tahun        = $_POST['tahun'];
    $tgl_mulai    = $_POST['tgl_mulai'];
    $tgl_selesai  = $_POST['tgl_selesai'];
    $biaya_daftar = $_POST['biaya_daftar'];
    $aktif        = $_POST['aktif'];

    $stmt = $conn->prepare("UPDATE gelombang SET nama=?, tahun=?, tgl_mulai=?, tgl_selesai=?, biaya_daftar=?, aktif=? WHERE id=?");
    $stmt->bind_param("ssssiii", $nama, $tahun, $tgl_mulai, $tgl_selesai, $biaya_daftar, $aktif, $id);

    if ($stmt->execute()) {
        $_SESSION['pesan'] = "Data Gelombang berhasil diupdate.";
    } else {
        $_SESSION['error'] = "Gagal update: " . $conn->error;
    }
    $stmt->close();
    header("Location: data_master.php");
    exit;
}

// === 3. EDIT WILAYAH ===
if (isset($_POST['edit_wilayah'])) {
    $id        = $_POST['id'];
    $kecamatan = $_POST['kecamatan'];
    $kabupaten = $_POST['kabupaten'];
    $provinsi  = $_POST['provinsi'];

    $stmt = $conn->prepare("UPDATE wilayah SET kecamatan=?, kabupaten=?, provinsi=? WHERE id=?");
    $stmt->bind_param("sssi", $kecamatan, $kabupaten, $provinsi, $id);

    if ($stmt->execute()) {
        $_SESSION['pesan'] = "Data Wilayah berhasil diupdate.";
    } else {
        $_SESSION['error'] = "Gagal update: " . $conn->error;
    }
    $stmt->close();
    header("Location: data_master.php");
    exit;
}
?>