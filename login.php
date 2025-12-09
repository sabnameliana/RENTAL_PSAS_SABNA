<?php
session_start();

include 'koneksi.php';
$username =$_POST['username'];
$password =($_POST['password']);

$data=mysqli_query($koneksi,"select * from user where username ='$username' and password='$password'" );

$cek = mysqli_num_rows($data);

if($cek > 0) {
    $d = mysqli_fetch_assoc($data);
    $_SESSION['status'] = "login";
    $_SESSION ['user_id']   = $d['user_id'];
     $_SESSION ['user_nama']   = $d['user_nama'];
    $_SESSION['username'] = $d['username'];
    $_SESSION['user_status'] = $d['user_status'];
   
    if ($d['user_status'] == 1){
        header("location:admin/index.php");}
     else if ($d['user_status'] == 2){
        header('location:user/index.php');
     } else{
        header("location:index.php?pesan=akses_ditolak");
     }
    } else{
        header("location: index.php?pesan=gagal");
     }

?>