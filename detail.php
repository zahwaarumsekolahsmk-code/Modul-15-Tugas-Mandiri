<?php
include "koneksi.php";
$nis = $_GET['nis'];
$query = "SELECT * FROM tb_siswa WHERE nis='$nis'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_array($hasil);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Data Siswa</title>
</head>
<body>

<h3>Detail Data Pendaftaran Ekstrakurikuler</h3>
<table border="1" cellpadding="6" cellspacing="0" width="500">
  <tr><td width="150"><b>NIS</b></td><td><?php echo $data['nis']; ?></td></tr>
  <tr><td><b>Nama</b></td><td><?php echo $data['nama']; ?></td></tr>
  <tr><td><b>Kelas</b></td><td><?php echo $data['kelas']; ?></td></tr>
  <tr><td><b>Tgl Lahir</b></td><td><?php echo $data['ttl']; ?></td></tr>
  <tr><td><b>Alamat</b></td><td><?php echo $data['alamat']; ?></td></tr>
  <tr><td><b>Kota</b></td><td><?php echo $data['kota']; ?></td></tr>
  <tr><td><b>Jenis Kelamin</b></td><td><?php echo $data['jk']; ?></td></tr>
  <tr><td><b>Hobi</b></td><td><?php echo $data['hobi']; ?></td></tr>
  <tr><td><b>Ekskul</b></td><td><?php echo $data['ekskul']; ?></td></tr>
</table>
<br>
<a href="tampil.php">Kembali</a>

</body>
</html>