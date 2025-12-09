<?php
    include '../koneksi.php';
    $nomor = $_POST['kendaraan_nomor'];
    $nama = $_POST['kendaraan_nama'];
    $tipe = $_POST['kendaraan_tipe'];
    $harga_perhari = $_POST['kendaraan_harga_perhari'];
    mysqli_query($koneksi,"insert into kendaraan values('$nomor','$nama','$tipe', '$harga_perhari')");
    header("location:kendaraan.php");
?>
