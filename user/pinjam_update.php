<?php
include '../koneksi.php';

    $id = $_POST['pinjam_id'];
    $nomor = $_POST['kendaraan_nomor'];
    $user = $_POST['user_id'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];
    $status = $_POST['pinjam_status'];

mysqli_query($koneksi, "update pinjam set kendaraan_nomor='$nomor', user_id='$user', tgl_pinjam='$tgl_pinjam', tgl_kembali='$tgl_kembali', pinjam_status='$status' where pinjam_id='$id'");

echo "<script>alert('Data Telah Diubah'); window.location.href='pinjam.php'</script>";
?>

