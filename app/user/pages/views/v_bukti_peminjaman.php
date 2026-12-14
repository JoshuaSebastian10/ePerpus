<?php
require_once __DIR__ . "/../../../../config/koneksi.php";
/** @var mysqli $koneksi */

$fullname = $_SESSION['fullname'];
echo $fullname;

$queryAktif = mysqli_query($koneksi, "
    SELECT b.*, p.nama_anggota, p.judul_buku, p.tanggal_peminjaman, p.kondisi_buku_saat_dipinjam
    FROM bukti_peminjaman b
    INNER JOIN peminjaman p ON b.id_peminjaman = p.id_peminjaman
    WHERE p.nama_anggota = '$fullname' AND p.tanggal_pengembalian = ''
    ORDER BY b.id_bukti DESC
");

$queryRiwayat = mysqli_query($koneksi, "
    SELECT b.*, p.nama_anggota, p.judul_buku, p.tanggal_peminjaman, p.tanggal_pengembalian, p.denda
    FROM bukti_peminjaman b
    INNER JOIN peminjaman p ON b.id_peminjaman = p.id_peminjaman
    WHERE p.nama_anggota = '$fullname' AND p.tanggal_pengembalian != ''
    ORDER BY b.id_bukti DESC
");


?>

<div class="content-wrapper">
    <section class="content-header">
        <h1 style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
            Bukti Peminjaman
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
            <li><a href="dashboard"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Bukti Peminjaman</li>
        </ol>
    </section>



    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="active"><a href="#bukti-aktif" data-toggle="tab">Bukti Peminjaman Aktif</a></li>
                        <li><a href="#bukti-riwayat" data-toggle="tab">Riwayat Bukti Peminjaman</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active table-responsive" id="bukti-aktif">
                            <table class="table table-bordered table-striped" id="example1">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Bukti</th>
                                        <th>Judul Buku</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Kondisi Dipinjam</th>
                                        <th>Status Verifikasi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    while ($row = mysqli_fetch_assoc($queryAktif)) :
                                        $badgeClass = ($row['status_verifikasi'] == 'Terverifikasi') ? 'label-success' : 'label-warning';
                                    ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><b><?= $row['kode_bukti']; ?></b></td>
                                            <td><?= $row['judul_buku']; ?></td>
                                            <td><?= $row['tanggal_peminjaman']; ?></td>
                                            <td><?= $row['kondisi_buku_saat_dipinjam']; ?></td>
                                            <td>
                                                <span class="label <?= $badgeClass; ?>">
                                                    <?= $row['status_verifikasi']; ?>
                                                </span>
                                            </td>
                                        <td>
                                            <a href="cetak-bukti?kode=<?= $row['kode_bukti']; ?>" target="_blank" class="btn btn-info btn-sm">
                                                <i class="fa fa-eye"></i> Lihat
                                            </a>
                                            <a href="cetak-bukti?kode=<?= $row['kode_bukti']; ?>&print=1" target="_blank" class="btn btn-primary btn-sm">
                                                <i class="fa fa-print"></i> Cetak
                                            </a>
                                        </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane table-responsive" id="bukti-riwayat">
                            <table class="table table-bordered table-striped" id="example2">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Bukti</th>
                                        <th>Judul Buku</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Denda</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no2 = 1;
                                    while ($row = mysqli_fetch_assoc($queryRiwayat)) :
                                    ?>
                                        <tr>
                                            <td><?= $no2++; ?></td>
                                            <td><b><?= $row['kode_bukti']; ?></b></td>
                                            <td><?= $row['judul_buku']; ?></td>
                                            <td><?= $row['tanggal_peminjaman']; ?></td>
                                            <td><?= $row['tanggal_pengembalian']; ?></td>
                                            <td><?= $row['denda']; ?></td>
                                            <td>
                                                
                                                <a href="cetak-bukti?kode=<?= $row['kode_bukti']; ?>" target="_blank" class="btn btn-info btn-sm">
                                                    <i class="fa fa-file-text-o"></i> Lihat Bukti
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- /.tab-content -->
                </div>
                <!-- /.nav-tabs-custom -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
</div>

<script src="../../assets/bower_components/jquery/dist/jquery.min.js"></script>
<script src="../../assets/dist/js/sweetalert.min.js"></script>
<script>
    <?php
    if (isset($_SESSION['berhasil']) && $_SESSION['berhasil'] <> '') {
        echo "swal({
            icon: 'success',
            title: 'Berhasil',
            text: '$_SESSION[berhasil]'
        })";
    }
    $_SESSION['berhasil'] = '';

    if (isset($_SESSION['gagal']) && $_SESSION['gagal'] <> '') {
        echo "swal({
            icon: 'error',
            title: 'Gagal',
            text: '$_SESSION[gagal]'
        })";
    }
    $_SESSION['gagal'] = '';
    ?>
</script>