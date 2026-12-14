<?php
require_once "../../config/koneksi.php";
/** @var mysqli $koneksi */

// 1. Atur salam berdasarkan waktu
date_default_timezone_set('Asia/Jakarta');
$jam = date("H:i");

if ($jam >= '05:00' && $jam < '10:00') {
    $salam = 'Pagi';
} elseif ($jam >= '10:00' && $jam < '15:00') {
    $salam = 'Siang';
} elseif ($jam >= '15:00' && $jam < '18:00') {
    $salam = 'Sore';
} else {
    $salam = 'Malam';
}

$qIdentitas = mysqli_query($koneksi, "SELECT * FROM identitas LIMIT 1");
$identitas = mysqli_fetch_assoc($qIdentitas);

$fullname = mysqli_real_escape_string($koneksi, $_SESSION['fullname']);

$qBuku = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM buku");
$totalBuku = mysqli_fetch_assoc($qBuku)['total'];

$qPinjam = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM peminjaman 
    WHERE nama_anggota = '$fullname' 
      AND (tanggal_pengembalian = '' OR tanggal_pengembalian IS NULL)
");
$totalPinjam = mysqli_fetch_assoc($qPinjam)['total'];

$qKembali = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM peminjaman 
    WHERE nama_anggota = '$fullname' 
      AND tanggal_pengembalian != '' 
      AND tanggal_pengembalian IS NOT NULL
");
$totalKembali = mysqli_fetch_assoc($qKembali)['total'];

$qBukti = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM bukti_peminjaman b
    INNER JOIN peminjaman p ON b.id_peminjaman = p.id_peminjaman
    WHERE p.nama_anggota = '$fullname' 
      AND b.status_verifikasi != 'Terverifikasi'
");
$totalBelumVerif = mysqli_fetch_assoc($qBukti)['total'];
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1 style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
            Dashboard
            <small>
                <script type='text/javascript'>
                    var months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    var myDays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                    var date = new Date();
                    var day = date.getDate();
                    var month = date.getMonth();
                    var thisDay = myDays[date.getDay()];
                    var yy = date.getYear();
                    var year = (yy < 1000) ? yy + 1900 : yy;
                    document.write(thisDay + ', ' + day + ' ' + months[month] + ' ' + year);
                </script>
            </small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Dashboard</li>
        </ol>
    </section>

  
    <section class="content">
 
        <div class="alert alert-secondary" style="color: #383d41; background-color: #e2e3e5; border-color: #d6d8db;">
            Selamat <?= $salam; ?>, <b><?= htmlspecialchars($_SESSION['fullname']); ?></b>! Selamat datang di <b><?= htmlspecialchars($identitas['nama_app']); ?></b>.
        </div>

        <div class="row">
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-aqua">
                    <div class="inner">
                        <h3><?= $totalBuku; ?></h3>
                        <p>Buku Tersedia</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-book"></i>
                    </div>
                    <a href="peminjaman-buku" class="small-box-footer">
                        Pinjam Buku <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-yellow">
                    <div class="inner">
                        <h3><?= $totalPinjam; ?></h3>
                        <p>Sedang Dipinjam</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-sign-out"></i>
                    </div>
                    <a href="pengembalian-buku" class="small-box-footer">
                        Kembalikan Buku <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-green">
                    <div class="inner">
                        <h3><?= $totalKembali; ?></h3>
                        <p>Sudah Dikembalikan</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-check-square-o"></i>
                    </div>
                    <a href="pengembalian-buku" class="small-box-footer">
                        Lihat Riwayat <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-red">
                    <div class="inner">
                        <h3><?= $totalBelumVerif; ?></h3>
                        <p>Menunggu Verifikasi</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-ticket"></i>
                    </div>
                    <a href="bukti-peminjaman" class="small-box-footer">
                        Lihat Bukti <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="box box-default">
            <div class="box-body text-center" style="padding: 35px 20px;">
                <img src="../../assets/dist/img/logo_app.png" width="110" height="110" alt="Logo Aplikasi" style="margin-bottom: 15px;">
                <h2 style="font-family: 'Quicksand', sans-serif; font-weight: bold; margin-top: 0;">
                    <?= htmlspecialchars($identitas['nama_app']); ?>
                </h2>
                <p class="text-muted" style="margin-bottom: 0;">
                    <i class="fa fa-map-marker"></i> <?= htmlspecialchars($identitas['alamat_app']); ?>
                     | 
                    <i class="fa fa-envelope"></i> <?= htmlspecialchars($identitas['email_app']); ?>
                     | 
                    <i class="fa fa-phone"></i> <?= htmlspecialchars($identitas['nomor_hp']); ?>
                </p>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>