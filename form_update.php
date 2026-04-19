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
  <title>Edit Data Siswa</title>
</head>
<body>

<h3>Edit Data Pendaftaran Ekstrakurikuler</h3>
<form method="POST" action="proses_update.php">
  <table border="1" cellpadding="8" cellspacing="0" width="500">
    <tr>
      <td>NIS</td><td>:</td>
      <td><input type="text" name="nis" value="<?php echo $data['nis']; ?>" readonly></td>
    </tr>
    <tr>
      <td>Nama</td><td>:</td>
      <td><input type="text" name="nama" value="<?php echo $data['nama']; ?>"></td>
    </tr>
    <tr>
      <td>Kelas</td><td>:</td>
      <td>
        <select name="kelas">
          <option <?php if($data['kelas']=='X') echo 'selected'; ?>>X</option>
          <option <?php if($data['kelas']=='XI') echo 'selected'; ?>>XI</option>
          <option <?php if($data['kelas']=='XII') echo 'selected'; ?>>XII</option>
        </select>
      </td>
    </tr>
    <tr>
      <td>Tgl Lahir</td><td>:</td>
      <td><input type="date" name="ttl" value="<?php echo $data['ttl']; ?>"></td>
    </tr>
    <tr>
      <td>Alamat</td><td>:</td>
      <td><textarea name="alamat" rows="3" cols="33"><?php echo $data['alamat']; ?></textarea></td>
    </tr>
    <tr>
      <td>Kota</td><td>:</td>
      <td><input type="text" name="kota" value="<?php echo $data['kota']; ?>"></td>
    </tr>
    <tr>
      <td>Jenis Kelamin</td><td>:</td>
      <td>
        <input type="radio" name="jk" value="L" <?php if($data['jk']=='L') echo 'checked'; ?>> Laki-Laki
        <input type="radio" name="jk" value="P" <?php if($data['jk']=='P') echo 'checked'; ?>> Perempuan
      </td>
    </tr>
    <tr>
      <td>Hobi</td><td>:</td>
      <td>
        <?php
        $hobiList = ['Membaca','Olahraga','Menyanyi','Menari','Traveling'];
        $hobiData = explode(', ', $data['hobi']);
        foreach($hobiList as $h) {
          $checked = in_array($h, $hobiData) ? 'checked' : '';
          echo "<input type='checkbox' name='hobi[]' value='$h' $checked> $h<br>";
        }
        ?>
      </td>
    </tr>
    <tr>
      <td>Ekskul</td><td>:</td>
      <td>
        <select name="ekskul[]" multiple size="8">
          <?php
          $ekskulList = ['Pramuka','Basket','Volly','Band','Seni Tari','Robotic','Bulu Tangkis','Paduan Suara','Futsal'];
          $ekskulData = explode(', ', $data['ekskul']);
          foreach($ekskulList as $e) {
            $selected = in_array($e, $ekskulData) ? 'selected' : '';
            echo "<option $selected>$e</option>";
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td colspan="3">
        <input type="submit" name="submit" value="KIRIM">
        <input type="reset" value="RESET">
      </td>
    </tr>
  </table>
</form>
<br>
<a href="tampil.php">Kembali</a>

</body>
</html>