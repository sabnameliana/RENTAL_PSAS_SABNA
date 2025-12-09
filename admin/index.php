<?php
    include 'header.php';
    include '../koneksi.php';

    if (!isset($_SESSION['username']) || $_SESSION['user_status'] != 1) {
        header("location:../index.php?pesan=belum_login");
        exit();
    }
?>

<div class="container">
    <div class="alert alert-info text-center">
        <h4 style="margin-bottom: 0px;">
            <b>Selamat Datang!</b> Sistem Informasi Rental Kendaraan</h4>
    </div>

    <div class="panel">
        <div class="panel-heading">
            <h4>Dashboard</h4>
        </div>
        <div class="panel-body">
            <div class="row">

                <div class="col-md-3">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-road"></i>
                                <span class="pull-right">
                                    <?php
                                        $kendaraan = mysqli_query($koneksi, "SELECT * FROM kendaraan");
                                        echo mysqli_num_rows($kendaraan);
                                    ?>
                                </span>
                            </h1>
                            Jumlah Kendaraan
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="panel panel-warning">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-retweet"></i>
                                <span class="pull-right">
                                    <?php
                                        $pinjam_aktif = mysqli_query($koneksi, "SELECT * FROM pinjam WHERE pinjam_status='1'");
                                        echo mysqli_num_rows($pinjam_aktif);
                                    ?>
                                </span>
                            </h1>
                            Kendaraan Dipinjam
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-ok"></i>
                                <span class="pull-right">
                                    <?php
                                        $pinjam_kembali = mysqli_query($koneksi, "SELECT * FROM pinjam WHERE pinjam_status='2'");
                                        echo mysqli_num_rows($pinjam_kembali);
                                    ?>
                                </span>
                            </h1>
                            Kendaraan Dikembalikan
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-user"></i>
                                <span class="pull-right">
                                    <?php
                                        $user = mysqli_query($koneksi, "SELECT * FROM user");
                                        echo mysqli_num_rows($user);
                                    ?>
                                </span>
                            </h1>
                            Total User Terdaftar
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-heading">
            <h4>Riwayat Peminjaman Terakhir</h4>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr>
                    <th width="1%">No</th>
                    <th>ID Pinjam</th>
                    <th>Kendaraan</th>
                    <th>User</th>
                    <th>Tgl. Pinjam</th>
                    <th>Tgl. Kembali</th>
                    <th>Status</th>
                </tr>

                <?php
                $data = mysqli_query($koneksi,
                    "SELECT * FROM pinjam 
                     JOIN user ON pinjam.user_id = user.user_id
                     JOIN kendaraan ON pinjam.kendaraan_nomor = kendaraan.kendaraan_nomor
                     ORDER BY pinjam_id DESC LIMIT 10"
                );
                $no = 1;

                while ($d = mysqli_fetch_array($data)) {
                ?>

                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['pinjam_id']; ?></td>
                    <td><?= $d['kendaraan_nama']; ?> (<?= $d['kendaraan_nomor']; ?>)</td>
                    <td><?= $d['user_nama']; ?></td>
                    <td><?= $d['tgl_pinjam']; ?></td>
                    <td><?= $d['tgl_kembali']; ?></td>

                    <td>
                        <?php
                            if ($d['pinjam_status'] == '1') {
                                echo "<div class='label label-warning'>Dipinjam</div>";
                            } elseif ($d['pinjam_status'] == '2') {
                                echo "<div class='label label-success'>Dikembalikan</div>";
                            }
                        ?>
                    </td>
                </tr>

                <?php 
                } 
                ?>

            </table>
        </div>
    </div>

</div>