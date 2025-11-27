<!DOCTYPE html>
<html lang="id">
<head>
<title>Verifikasi Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="icon" type="image/png" href="../img/logo SMK.png">
</head>

<body class="p-5">

<div class="container col-md-8">

<h3 class="text-primary mb-4">Verifikasi Berkas Pendaftar</h3>

<table class="table table-bordered">
<tr><th>Nama</th><th>Berkas</th><th>Aksi</th></tr>

<tr>
<td>Calon Siswa</td>
<td>Ijazah + KK</td>
<td>
  <a href="admin/update.php?status=terima" class="btn btn-success btn-sm">Terima</a>
  <a href="admin/update.php?status=tolak" class="btn btn-danger btn-sm">Tolak</a>
</td>
</tr>

</table>

</div>

</body>
</html>