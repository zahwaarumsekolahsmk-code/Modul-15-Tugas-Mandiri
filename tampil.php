<?php 
session_start();
if (!isset($_SESSION['namauser'])) {
    header('location:login.php');
    exit;
}
include "koneksi.php"; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Ekstrakurikuler</title>
</head>
<body>

<h3>Data Pendaftaran Ekstrakurikuler</h3>
<p>Selamat datang, <b><?php echo $_SESSION['namauser']; ?></b> | 
<a href="logout.php">Logout</a></p>

<a href="insert.php">+ Tambah Data</a><br><br>

<table border="1" cellpadding="6" cellspacing="0">
  <tr>
    <th>No</th>
    <th>NIS</th>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Tgl Lahir</th>
    <th>Kota</th>
    <th>JK</th>
    <th>Hobi</th>
    <th>Ekskul</th>
    <th colspan="3">Action</th>
  </tr>

<?php
$query = "SELECT * FROM tb_siswa";
$hasil = mysqli_query($koneksi, $query);
$no = 1;
$jum = mysqli_num_rows($hasil);
echo "Banyak Data: " . $jum . "<br><br>";

while ($data = mysqli_fetch_array($hasil)) {
?>
  <tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $data['nis']; ?></td>
    <td><?php echo $data['nama']; ?></td>
    <td><?php echo $data['kelas']; ?></td>
    <td><?php echo $data['ttl']; ?></td>
    <td><?php echo $data['kota']; ?></td>
    <td><?php echo $data['jk']; ?></td>
    <td><?php echo $data['hobi']; ?></td>
    <td><?php echo $data['ekskul']; ?></td>
    <td><a href="detail.php?nis=<?php echo $data['nis']; ?>">Detail</a></td>
    <td><a href="form_update.php?nis=<?php echo $data['nis']; ?>">Edit</a></td>
    <td><a href="delete.php?nis=<?php echo $data['nis']; ?>" onclick="return confirm('Yakin hapus data ini?')">Delete</a></td>
  </tr>
<?php } ?>
</table>

</body>
</html>