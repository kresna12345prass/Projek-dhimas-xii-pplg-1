<?php
$status = $_GET['status'];

if ($status == "terima") {
  echo "<h1>SISWA DITERIMA ✔️</h1>";
  echo "<a href='../pembayaran.php'>Lanjut Pembayaran</a>";
} else {
  echo "<h1>SISWA DITOLAK ❌</h1>";
}
?>