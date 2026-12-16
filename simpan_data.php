<?php
include('koneksi.php');
$nim = $_POST['txtnim'];
$nama = $_POST['txtnama'];
$alamat = $_POST['txtalamat'];
$jurusan = $_POST['txtjurusan'];
$telpon = $_POST['txttelpon'];

$squery = mysqli_query($koneksi, "INSERT INTO tbl_mahasiswa VALUES ('$nim','$nama','$alamat','$jurusan','$telpon')");

if($squery){
  header('location:input_data.php?message=success');
}
?>