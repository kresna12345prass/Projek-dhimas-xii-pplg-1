<?php session_start(); ?>

<!DOCTYPE html>
<html lang="id">
<head>
<title>Formulir Biodata</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="icon" type="image/png" href="../img/logo SMK.png">
</head>

<body class="p-5">

<div class="container col-md-7">

<h3 class="text-primary">Formulir Biodata</h3>

<form method="POST" action="../acount/upload_berkas.php">

    <label>Nama Lengkap</label>
    <input type="text" name="nama" required class="form-control mb-3">

    <label>Alamat</label>
    <textarea name="alamat" required class="form-control mb-3"></textarea>

    <label>Jurusan Pilihan</label>
    <select name="jurusan" class="form-select mb-3">
        <option>RPL</option>
        <option>TKJ</option>
        <option>Akuntansi</option>
    </select>

    <button class="btn btn-primary w-100">Lanjut Upload Berkas</button>

</form>
</div>

</body>
</html>