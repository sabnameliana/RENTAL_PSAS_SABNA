<?php
     include 'header.php';
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
        <h4>Data Pinjam</h4>
    </div>
    <div class="panel-body">
        <a href="pinjam_tambah.php" class="btn btn-sm btn-info pull-right">Tambah</a>
        <br><br>
        <table class="table table-bordered table-striped">
            <tr>
                <th>No</th>
                <th>ID Pinjam</th>
                <th>Nomor Kendaraan</th>
                <th>User ID</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status Pinjam</th>
                <th>OPSI</th>
            </tr>
            <?php
                include '../koneksi.php';
                $data = mysqli_query($koneksi,"select * from pinjam");
                $no = 1;
                while ($d=mysqli_fetch_array($data)){
             ?>
                <tr>
                        <td><?php echo $no++;?></td>
                        <td><?php echo $d['pinjam_id'];?></td>
                        <td><?php echo $d['kendaraan_nomor'];?></td>
                        <td><?php echo $d['user_id'];?></td>
                        <td><?php echo $d['tgl_pinjam'];?></td>
                        <td><?php echo $d['tgl_kembali'];?></td>
                        <td><?php echo $d['pinjam_status'];?></td>
                        
                        <td>
                            <?php 
                                if($d['pinjam_status'] == 1){
                                echo "<span class='label label-warning'>Dipinjam</span>";
                                } else {
                                echo "<span class='label label-success'>Dikembalikan</span>";
                                }
                            ?>
                    </td>
                        <td>
                            <a href = "pinjam_edit.php?id=<?php echo $d['pinjam_id']; ?>" class="btn btn-sm btn-info">Edit</a>
                             <a href = "pinjam_hapus.php?id=<?php echo $d['pinjam_id']; ?>" class="btn btn-sm btn-danger">Hapus</a>
                        </td>

                </tr>
            <?php
                }
            ?>  
         </table>
    </div>
</div>

