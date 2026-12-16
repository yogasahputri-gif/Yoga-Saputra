<html>
<head><title>SISTEM AKADEMIK</title></head>
<body>
<?php 
if(!empty($_GET['message']) && $_GET['message']=='success'){
  echo "<script>alert('simpan data berhasil')</script>";
}
?>
<form action="simpan_data.php" method="post">
<table align="center">
<tr><td colspan="3" align="center"><b>OLAH DATA MAHASISWA</b></td></tr>
<tr><td>NIM</td><td>:</td><td><input type="text" name="txtnim"></td></tr>
<tr><td>NAMA</td><td>:</td><td><input type="text" name="txtnama"></td></tr>
<tr><td>ALAMAT</td><td>:</td><td><input type="text" name="txtalamat"></td></tr>
<tr><td>JURUSAN</td><td>:</td><td><input type="text" name="txtjurusan"></td></tr>
<tr><td>NO. TELPHONE</td><td>:</td><td><input type="text" name="txttelpon"></td></tr>
<tr><td></td><td></td><td>
<input type="submit" value="Simpan">
<input type="reset" value="Reset">
</td></tr>
</table>
</form>
<a href="lihat_data.php">Lihat Data</a>
</body>
</html>