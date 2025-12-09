<?php
    include '../koneksi.php';
    $id = $_POST['pinjam_id'];
    $nomor = $_POST['kendaraan_nomor'];
    $user = $_POST['user_id'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];
    $status = $_POST['pinjam_status'];
    mysqli_query($koneksi,"insert into pinjam values('$id','$nomor','$user', '$tgl_pinjam', '$tgl_kembali', '$status')");
    header("location:pinjam.php");
?>
