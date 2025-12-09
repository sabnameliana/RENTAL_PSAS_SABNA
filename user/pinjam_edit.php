<?php

session_start();
include 'header.php';
include '../koneksi.php';

if(!isset($_SESSION['username']) || $_SESSION['user_status'] != 2){
    header("location:../index.php?pesan=belum_login");
    exit();
}

?>

<div class="container">
    <br><br><br>
    <div class="col-md-5 col-md-offset-3">
         <div class="panel">
            <div class="panel-heading">
            <h4>Edit Pinjam</h4>
                 </div>
                <div class="panel-body">

                    <?php
                        include '../koneksi.php';
                        $id = $_GET['id'];
                        $data = mysqli_query($koneksi,"select * from pinjam where pinjam_id='$id'");
                        $d=mysqli_fetch_array($data);
                        $user = mysqli_query($koneksi, "SELECT * FROM user ORDER BY user_nama ASC");
                        $kendaraan = mysqli_query($koneksi, "SELECT * FROM kendaraan ORDER BY kendaraan_nama ASC");{
                        ?>

                   <form method="POST" action="pinjam_update.php">

                    <input type="hidden" name="id" value="<?php echo $d['pinjam_id']; ?>">
                    
                <div class="form-group">
                    <label>ID Pinjam</label>
                    <input type="number" class="form-control" name="pinjam_id" value="<?php echo $d['pinjam_id']; ?>">
                </div>
                 <div class="form-group">
                    <label>Kendaraan</label>
                    <input type="number" name="kendaraan_nomor" class="form-control"  value="<?php echo $d['kendaraan_nomor']; ?>">
                </div>
                <div class="form-group">
                    <label>user ID</label>
                    <input type="number" name="user_id" class="form-control"  value="<?php echo $d['user_id']; ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" class="form-control"  value="<?php echo $d['tgl_pinjam']; ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" class="form-control"  value="<?php echo $d['tgl_kembali']; ?>">
                </div>
                <div class="form-group">
                    <label>Status Peminjaman</label>
                    <select name="pinjam_status" class="form-control">
                        <option value="1" <?= ($d['pinjam_status']==1)?'selected':''; ?>>Dipinjam</option>
                        <option value="2" <?= ($d['pinjam_status']==2)?'selected':''; ?>>Dikembalikan</option>
                    </select>
                </div>
                <br>
                 <input type="submit" class="btn btn-primary" value="Simpan">
                </form>
                    <?php
                        }
                    ?>
            </div>
        <div>
    </div>
</div>