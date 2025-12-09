<?php
    include 'header.php';
?>

<div class="container">
    <br><br><br>
    <div class="col-md-5 col-md-offset-3">
         <div class="panel">
            <div class="panel-heading">
            <h4>Edit Kendaraan</h4>
                 </div>
                <div class="panel-body">

                    <?php
                        include '../koneksi.php';
                        $nomor = $_GET['id'];
                        $data = mysqli_query($koneksi,"select * from kendaraan where kendaraan_nomor='$nomor'");
                        while ($d=mysqli_fetch_array($data)){
                        ?>

                    <form method="POST" action="kendaraan_update.php">
                        <div class="form-group">
                    <input type="hidden" name="id" value="<?php echo $d['kendaraan_nomor']; ?>">

                    <label>Nomor Kendaraan</label>
                    <input type="number" class="form-control" name="kendaraan_nomor" value="<?php echo $d['kendaraan_nomor']; ?>">
                </div>
                 <div class="form-group">
                    <label>Nama Kendaraan</label>
                    <input type="txt" name="kendaraan_nama" class="form-control"  value="<?php echo $d['kendaraan_nama']; ?>">
                </div>
                <div class="form-group">
                    <label>Tipe Kendaraan</label>
                    <input type="text" name="kendaraan_tipe" class="form-control"  value="<?php echo $d['kendaraan_tipe']; ?>">
                </div>
                <div class="form-group">
                    <label>Harga Perhari</label>
                    <input type="text" name="kendaraan_harga_perhari" class="form-control"  value="<?php echo $d['kendaraan_harga_perhari']; ?>">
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