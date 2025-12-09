<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_rental_skanega");
if (mysqli_connect_errno()){
    echo "koneksi databse gagal : ".mysqli_connect_errno();
}
?>