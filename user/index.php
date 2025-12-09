<?php
session_start();
include '../koneksi.php'; 
include 'header.php'; 

// Cek Login & Status User (status = 2 untuk User)
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login' || $_SESSION['user_status'] != '2') {
    header("location:../index.php?pesan=belum_login");
    exit;
}

// Ambil data user dari session
$user_id   = $_SESSION['user_id'];
$user_nama = $_SESSION['user_nama']; // tambahkan ini agar nama user muncul

// Query riwayat peminjaman berdasarkan user yang login
$query_pinjam = "
    SELECT 
        p.pinjam_id, p.tgl_pinjam, p.tgl_kembali, p.pinjam_status,
        k.kendaraan_nama, k.kendaraan_nomor
    FROM 
        pinjam p
    JOIN 
        kendaraan k ON p.kendaraan_nomor = k.kendaraan_nomor
    WHERE 
        p.user_id = '$user_id'
    ORDER BY 
        p.pinjam_id DESC
";
$data = mysqli_query($koneksi, $query_pinjam);
?>

<div class="container">
    <div class="alert alert-info text-center">
        <h4 style="margin-bottom: 0px;">
            <b>Selamat Datang, <?php echo $user_nama; ?>!</b> 
            Halaman Dashboard User Rental Kendaraan
        </h4>
    </div>

     <!-- Riwayat Peminjaman User -->
    <div class="panel">
        <div class="panel-heading">
            <h4>Riwayat Peminjaman Terakhir</h4>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr>
                    <th>No</th>
                    <th>ID Pinjam</th>
                    <th>Kendaraan</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($koneksi,
                    "SELECT pinjam.*, kendaraan.kendaraan_nama, kendaraan.kendaraan_nomor
                     FROM pinjam
                     JOIN kendaraan ON pinjam.kendaraan_nomor = kendaraan.kendaraan_nomor
                     WHERE pinjam.user_id=$user_id
                     ORDER BY pinjam_id DESC LIMIT 10"
                );

                while($d = mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['pinjam_id']; ?></td>
                    <td><?= $d['kendaraan_nama']; ?> (<?= $d['kendaraan_nomor']; ?>)</td>
                    <td><?= $d['tgl_pinjam']; ?></td>
                    <td><?= $d['tgl_kembali']; ?></td>
                    <td>
                        <?php
                        if($d['pinjam_status'] == 1){
                            echo "<span class='label label-warning'>Dipinjam</span>";
                        } elseif($d['pinjam_status'] == 2){
                            echo "<span class='label label-success'>Dikembalikan</span>";
                        } else {
                            echo "<span class='label label-default'>-</span>";
                        }
                        ?>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>