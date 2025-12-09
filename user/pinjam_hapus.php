<?php
include '../koneksi.php';

if (!isset($_GET['id'])) {
    echo "ERROR: Parameter 'nomor' tidak ditemukan.";
    exit;
}

$id = $_GET['id'];
$query = "DELETE FROM pinjam WHERE pinjam_id = '$id'";

if (mysqli_query($koneksi, $query)) {  
    header("location:pinjam.php");
    exit();
} else {
    echo "Gagal menghapus kendaraan: " . mysqli_error($koneksi);
}
