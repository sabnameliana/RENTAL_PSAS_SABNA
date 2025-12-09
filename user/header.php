<?php

if (!isset($_SESSION['username']) || $_SESSION['user_status'] != 2) {
    header("location:../index.php?pesan=belum_login");
    exit();
}

$user_id   = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>User - Sistem Informasi Rental Kendaraan Anda</title>
    <link rel="stylesheet" type="text/css" href="../asset/css/bootstrap.css">
    <script type="text/javascript" src="../asset/js/jquery.js"></script>
    <script type="text/javascript" src="../asset/js/bootstrap.js"></script>
</head>
<body style="background:#f0f0f0">

<nav class="navbar navbar-inverse" style="border-radius:0px">
    <div class="container-fluid">

        <div class="navbar-header">
            <a class="navbar-brand" href="index.php">User Rental</a>
        </div>

    <ul class="nav navbar-nav">
        <li><a href="/RENTAL_PSAS_SABNA/user/index.php"><i class="glyphicon glyphicon-home"></i> Dashboard</a></li>
        <li><a href="/RENTAL_PSAS_SABNA/user/kendaraan.php"><i class="glyphicon glyphicon-road"></i> Kendaraan</a></li>
        <li><a href="/RENTAL_PSAS_SABNA/user/pinjam.php"><i class="glyphicon glyphicon-retweet"></i> Peminjaman</a></li>
    </ul>

        <ul class="nav navbar-nav navbar-right">
            <li><p class="navbar-text">Halo, <b><?= $_SESSION['username']; ?></b></p></li>
            <li><a href="../logout.php"><i class="glyphicon glyphicon-log-out"></i> Logout</a></li>
        </ul>

    </div>
</nav>