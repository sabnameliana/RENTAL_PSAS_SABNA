<?php
include '../koneksi.php';

$nomor = $_POST['kendaraan_nomor'];
$nama = $_POST['kendaraan_nama'];
$tipe = $_POST['kendaraan_tipe'];
$harga_perhari = $_POST['kendaraan_harga_perhari'];

mysqli_query($koneksi, "update kendaraan set kendaraan_nama='$nama', kendaraan_tipe='$tipe', kendaraan_harga_perhari='$harga_perhari' where kendaraan_nomor='$nomor'");

echo "<script>alert('Data Telah Diubah'); window.location.href='kendaraan.php'</script>";
?>
