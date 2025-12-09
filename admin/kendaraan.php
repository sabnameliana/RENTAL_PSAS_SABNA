<?php 
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Data Kendaraan</h4>
        </div>
        <div class="panel-body">
            <a href="kendaraan_tambah.php" class="btn btn-sm btn-info pull-right">Tambah Pinjam</a>
            <br><br>

            <table class="table table-bordered table-striped">
                <tr>
                    <th width="1%">No</th>
                    <th>Nomor</th>
                    <th>Nama Kendaraan</th>
                    <th>Tipe</th>
                    <th>Harga/Hari</th>
                    <th>Status</th>
                    <th width="18%">OPSI</th>
                </tr>

                <?php
                $data = mysqli_query($koneksi,"
                            SELECT k.*,
                            (
                            SELECT pinjam_status FROM pinjam 
                            WHERE kendaraan_nomor = k.kendaraan_nomor 
                            ORDER BY pinjam_id DESC LIMIT 1
                            ) AS status_pinjam
                            FROM kendaraan k
                            ");


                $no = 1;
                while ($d = mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['kendaraan_nomor']; ?></td>
                    <td><?= $d['kendaraan_nama']; ?></td>
                    <td><?= $d['kendaraan_tipe']; ?></td>
                    <td><?= $d['kendaraan_harga_perhari']; ?></td>

                    <td>
                        <?php if($d['status_pinjam'] == 1){ ?>
                            <span class="label label-danger">Dipinjam</span>
                        <?php } else { ?>
                            <span class="label label-success">Tersedia</span>
                        <?php } ?>
                    </td>

                    <td>
                        <a href="kendaraan_edit.php?id=<?= $d['kendaraan_nomor']; ?>" class="btn btn-sm btn-info">Edit</a>
                        <a href="kendaraan_hapus.php?id=<?= $d['kendaraan_nomor']; ?>" class="btn btn-sm btn-danger">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </table>

        </div>
    </div>
</div>
