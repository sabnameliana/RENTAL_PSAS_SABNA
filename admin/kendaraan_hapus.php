<?php
    include '../koneksi.php';
    $nomor = $_GET['id'];
    mysqli_query($koneksi,"delete from kendaraan where kendaraan_nomor='$nomor'");
   
    echo "<script>alert('Data akan dihapus?'); window.location.href='kendaraan.php'</script>";
?>