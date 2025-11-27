<?php
// acount/logout.php

// 1. Memulai sesi (wajib sebelum menghapus sesi)
session_start();

// 2. Hapus semua data sesi yang tersimpan
session_unset();
session_destroy();

// 3. Hentikan dan hapus cookie sesi (praktik terbaik)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Arahkan kembali ke halaman index.php (Dashboard Utama)
// Path: Keluar dari folder 'acount' menuju root folder
header("Location: ../index.php");
exit();
?>