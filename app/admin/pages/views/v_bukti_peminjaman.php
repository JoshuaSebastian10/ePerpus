<?php
require_once __DIR__ . "/../../../../config/koneksi.php";
/** @var mysqli $koneksi */

$query = mysqli_query($koneksi, "
    SELECT b.*, p.nama_anggota, p.judul_buku, p.tanggal_peminjaman, p.tanggal_pengembalian
    FROM bukti_peminjaman b
    INNER JOIN peminjaman p ON b.id_peminjaman = p.id_peminjaman
    ORDER BY b.id_bukti DESC
");
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1 style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
            Bukti Peminjaman
            <small>Verifikasi & Data Bukti Anggota</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="dashboard"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Bukti Peminjaman</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">Verifikasi Cepat Kode Bukti</h3>
                    </div>
                    <div class="box-body">
                        <form action="pages/function/BuktiPeminjaman.php?act=verifikasi_kode" method="POST">
                            <div class="input-group">
                                <input type="text" name="kodeBukti" class="form-control" placeholder="Masukkan atau scan kode bukti (contoh: BKT-20261209-0001)" required>
                                <span class="input-group-btn">
                                    <button type="submit" class="btn btn-primary btn-flat">
                                        <i class="fa fa-check"></i> Verifikasi
                                    </button>
                                </span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">Daftar Bukti Peminjaman</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Bukti</th>
                                    <th>Nama Anggota</th>
                                    <th>Judul Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Status Buku</th>
                                    <th>Status Verifikasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($query)) :
                                    $sudahKembali = (!empty($row['tanggal_pengembalian']) && $row['tanggal_pengembalian'] != '0000-00-00');
                                    $terverifikasi = ($row['status_verifikasi'] == 'Terverifikasi');
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><b><?= $row['kode_bukti']; ?></b></td>
                                        <td><?= $row['nama_anggota']; ?></td>
                                        <td><?= $row['judul_buku']; ?></td>
                                        <td><?= $row['tanggal_peminjaman']; ?></td>
                                        <td>
                                            <?php if ($sudahKembali) : ?>
                                                <span class="label label-success">Dikembalikan</span>
                                            <?php else : ?>
                                                <span class="label label-warning">Dipinjam</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="label <?= $terverifikasi ? 'label-success' : 'label-danger'; ?>">
                                                <?= $row['status_verifikasi']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (!$terverifikasi) : ?>
                                                <a href="pages/function/BuktiPeminjaman.php?act=verifikasi&id=<?= $row['id_bukti']; ?>" class="btn btn-success btn-sm">
                                                    <i class="fa fa-check"></i> Verifikasi
                                                </a>
                                            <?php endif; ?>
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
                </div>
            </div>
        </div>
    </section>
</div>

<script src="../../assets/bower_components/jquery/dist/jquery.min.js"></script>
<script src="../../assets/dist/js/sweetalert.min.js"></script>
<script>
    <?php
    if (isset($_SESSION['berhasil']) && $_SESSION['berhasil'] <> '') {
        echo "swal({ icon: 'success', title: 'Berhasil', text: '$_SESSION[berhasil]' });";
    }
    $_SESSION['berhasil'] = '';

    if (isset($_SESSION['gagal']) && $_SESSION['gagal'] <> '') {
        echo "swal({ icon: 'error', title: 'Gagal', text: '$_SESSION[gagal]' });";
    }
    $_SESSION['gagal'] = '';
    ?>
</script>