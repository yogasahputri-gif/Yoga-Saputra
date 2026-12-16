<html>
<head><title>SISTEM AKADEMIK</title></head>
<body>
<table border="1" width="100%">
<tr><td colspan="5" align="center">LIST DATA</td></tr>
<tr><th>Nim</th><th>Nama</th><th>Alamat</th><th>Jurusan</th><th>Telpon</th></tr>
<?php
include("koneksi.php");
$sqlview = mysqli_query($koneksi, "SELECT * FROM tbl_mahasiswa");
while($row = mysqli_fetch_array($sqlview)){
  echo "<tr>";
  echo "<td>".$row[0]."</td>";
  echo "<td>".$row[1]."</td>";
  echo "<td>".$row[2]."</td>";
  echo "<td>".$row[3]."</td>";
  echo "<td>".$row[4]."</td>";
  echo "</tr>";
}
?>
</table>
<a href="input_data.php">Input Data</a>
</body>
</html>