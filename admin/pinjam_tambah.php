<?php
session_start();
include '../koneksi.php';
include 'header.php';

if (!isset($_SESSION['status']) || $_SESSION['user_status'] != '2') {
    header("location:../index.php?pesan=belum_login");
    exit;
}
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Ajukan Peminjaman Kendaraan</h4>
        </div>
        <div class="panel-body">
            <form method="post" action="pinjam_aksi.php">
                <div class="form-group">
                    <label>Kendaraan</label>
                    <select name="kendaraan_nomor" class="form-control" required>
                        <option value="">-- Pilih Kendaraan --</option>
                        <?php
                        $data = mysqli_query($koneksi,"SELECT * FROM kendaraan WHERE kendaraan_status = 1");
                        while($d = mysqli_fetch_array($data)){
                        ?>
                            <option value="<?php echo $d['kendaraan_nomor']; ?>">
                                <?php echo $d['kendaraan_nama']." - ".$d['kendaraan_nomor']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" class="form-control" required>
                </div>

                <input type="submit" class="btn btn-primary" value="Ajukan Pinjam">
            </form>
        </div>
    </div>
</div>
