<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pendaftaran Ekstrakurikuler</title>
</head>
<body>

<form method="POST" action="">
  <table border="1" cellpadding="8" cellspacing="0" width="500">
    <tr>
      <td colspan="3" align="center">
        <font color="purple"><b>Pendaftaran Ekstrakurikuler</b></font>
      </td>
    </tr>
    <tr><td colspan="3"><hr></td></tr>
    <tr>
      <td>NIS</td><td>:</td>
      <td><input type="text" name="nis" size="20"> <font color="red">*</font></td>
    </tr>
    <tr>
      <td>Nama</td><td>:</td>
      <td><input type="text" name="nama" size="35"></td>
    </tr>
    <tr>
      <td>Kelas</td><td>:</td>
      <td>
        <select name="kelas">
          <option>X</option>
          <option>XI</option>
          <option>XII</option>
        </select>
      </td>
    </tr>
    <tr>
      <td>Tgl Lahir</td><td>:</td>
      <td>
        <input type="text" name="dd" size="4" maxlength="2"> /
        <input type="text" name="mm" size="4" maxlength="2"> /
        <input type="text" name="yyyy" size="6" maxlength="4">
      </td>
    </tr>
    <tr>
      <td>Alamat</td><td>:</td>
      <td><textarea name="alamat" rows="3" cols="33"></textarea></td>
    </tr>
    <tr>
      <td>Kota</td><td>:</td>
      <td><input type="text" name="kota" size="20"></td>
    </tr>
    <tr>
      <td>Jenis Kelamin</td><td>:</td>
      <td>
        <input type="radio" name="jk" value="L"> Laki-Laki
        <input type="radio" name="jk" value="P"> Perempuan
      </td>
    </tr>
    <tr>
      <td>Hobby</td><td>:</td>
      <td>
        <input type="checkbox" name="hobi[]" value="Membaca"> Membaca<br>
        <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga<br>
        <input type="checkbox" name="hobi[]" value="Menyanyi"> Menyanyi<br>
        <input type="checkbox" name="hobi[]" value="Menari"> Menari<br>
        <input type="checkbox" name="hobi[]" value="Traveling"> Traveling
      </td>
    </tr>
    <tr>
      <td>Pilihan Ekskul</td><td>:</td>
      <td>
        <select name="ekskul[]" multiple size="8">
          <option>Pramuka</option>
          <option>Basket</option>
          <option>Volly</option>
          <option>Band</option>
          <option>Seni Tari</option>
          <option>Robotic</option>
          <option>Bulu Tangkis</option>
          <option>Paduan Suara</option>
          <option>Futsal</option>
        </select>
      </td>
    </tr>
    <tr>
      <td colspan="3">
        <input type="submit" name="submit" value="Kirim">
        <input type="reset" value="Cancel">
        <br><font color="red">* Harus Di isi</font>
      </td>
    </tr>
  </table>
</form>

<?php
if (isset($_POST['submit'])) {
    $nis    = $_POST['nis'];
    $nama   = $_POST['nama'];
    $kelas  = $_POST['kelas'];
    $ttl    = $_POST['yyyy'] . '-' . $_POST['mm'] . '-' . $_POST['dd'];
    $alamat = $_POST['alamat'];
    $kota   = $_POST['kota'];
    $jk     = $_POST['jk'];
    $hobi   = isset($_POST['hobi']) ? implode(', ', $_POST['hobi']) : '-';
    $ekskul = isset($_POST['ekskul']) ? implode(', ', $_POST['ekskul']) : '-';

    if (empty($nis)) {
        echo "<script>alert('NIS harus diisi!');</script>";
    } else {
        $query = "INSERT INTO tb_siswa (nis, nama, kelas, ttl, alamat, kota, jk, hobi, ekskul) 
                  VALUES ('$nis','$nama','$kelas','$ttl','$alamat','$kota','$jk','$hobi','$ekskul')";
        $hasil = mysqli_query($koneksi, $query);
        if ($hasil) {
            echo "<script>alert('Data berhasil disimpan!'); window.location='tampil.php';</script>";
        } else {
            echo "Gagal: " . mysqli_error($koneksi);
        }
    }
}
?>
</body>
</html>