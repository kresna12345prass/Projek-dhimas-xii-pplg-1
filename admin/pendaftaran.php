<?php
require "../config/koneksi.php";

$query = $conn->query("SELECT p.id, p.no_pendaftaran, pd.nama, j.nama AS jurusan, p.status 
                       FROM pendaftar p
                       LEFT JOIN pendaftar_data_siswa pd ON pd.pendaftar_id = p.id
                       LEFT JOIN jurusan j ON j.id = p.jurusan_id
                       ORDER BY p.id DESC");
?>
<table border="1" cellpadding="8" width="100%">
<tr>
    <th>No</th>
    <th>No Pendaftaran</th>
    <th>Nama</th>
    <th>Jurusan</th>
    <th>Status</th>
</tr>

<?php $no=1; while($row = $query->fetch_assoc()): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['no_pendaftaran'] ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['jurusan'] ?></td>
    <td><?= $row['status'] ?></td>
</tr>
<?php endwhile; ?>
</table>