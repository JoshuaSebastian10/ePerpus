<?php
session_start();
require_once __DIR__ . "/../../../../config/koneksi.php";
/** @var mysqli $koneksi */

if (empty($_SESSION['fullname'])) {
    die("Akses ditolak. Silakan login terlebih dahulu.");
}


if (empty($_GET['kode'])) {
    die("Kode bukti peminjaman tidak ditemukan.");
}

$kode = mysqli_real_escape_string($koneksi, $_GET['kode']);
$fullname = mysqli_real_escape_string($koneksi, $_SESSION['fullname']);
$autoPrint = (isset($_GET['print']) && $_GET['print'] == '1');

$query = mysqli_query($koneksi, "
    SELECT b.*, 
           p.nama_anggota, 
           p.judul_buku, 
           p.tanggal_peminjaman, 
           p.tanggal_pengembalian, 
           p.kondisi_buku_saat_dipinjam, 
           p.kondisi_buku_saat_dikembalikan,
           p.denda
    FROM bukti_peminjaman b
    INNER JOIN peminjaman p ON b.id_peminjaman = p.id_peminjaman
    WHERE b.kode_bukti = '$kode' AND p.nama_anggota = '$fullname'
    LIMIT 1
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data bukti peminjaman tidak ditemukan.");
}

$sudahKembali = (!empty($data['tanggal_pengembalian']) && $data['tanggal_pengembalian'] != '0000-00-00');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman - <?= $data['kode_bukti']; ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px 15px;
            color: #333;
        }
        .struk {
            max-width: 480px;
            margin: 0 auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 28px;
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #ddd;
            padding-bottom: 16px;
            margin-bottom: 18px;
        }
        .header h2 { margin: 0; font-size: 20px; }
        .header p { margin: 4px 0 0; color: #666; font-size: 13px; }
        .kode {
            display: inline-block;
            margin-top: 10px;
            padding: 6px 14px;
            background: #eef4ff;
            color: #1d4ed8;
            font-weight: bold;
            border-radius: 6px;
            letter-spacing: 1px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        td {
            padding: 8px 0;
            vertical-align: top;
        }
        td.label { color: #666; width: 45%; }
        td.val { font-weight: 600; text-align: right; }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-pinjam { background: #fef3c7; color: #b45309; }
        .badge-kembali { background: #dcfce7; color: #15803d; }
        .footer-note {
            text-align: center;
            border-top: 2px dashed #ddd;
            margin-top: 18px;
            padding-top: 14px;
            font-size: 12px;
            color: #777;
        }
        .actions {
            max-width: 480px;
            margin: 16px auto 0;
            display: flex;
            gap: 10px;
        }
        .btn {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-print { background: #2563eb; color: #fff; }
        .btn-back { background: #e5e7eb; color: #333; }

        @media print {
            body { background: #fff; padding: 0; }
            .struk { box-shadow: none; border: 1px solid #ddd; }
            .actions { display: none; }
        }
    </style>
</head>
<body>

<div class="struk">
    <div class="header">
        <h2>BUKTI PEMINJAMAN BUKU</h2>
        <p>E-Perpus Digital</p>
        <div class="kode"><?= $data['kode_bukti']; ?></div>
    </div>

    <table>
        <tr>
            <td class="label">Nama Anggota</td>
            <td class="val"><?= $data['nama_anggota']; ?></td>
        </tr>
        <tr>
            <td class="label">Judul Buku</td>
            <td class="val"><?= $data['judul_buku']; ?></td>
        </tr>
        <tr>
            <td class="label">Tanggal Pinjam</td>
            <td class="val"><?= $data['tanggal_peminjaman']; ?></td>
        </tr>
        <tr>
            <td class="label">Kondisi Dipinjam</td>
            <td class="val"><?= $data['kondisi_buku_saat_dipinjam']; ?></td>
        </tr>
        <?php if ($sudahKembali) : ?>
            <tr>
                <td class="label">Tanggal Kembali</td>
                <td class="val"><?= $data['tanggal_pengembalian']; ?></td>
            </tr>
            <tr>
                <td class="label">Kondisi Dikembalikan</td>
                <td class="val"><?= $data['kondisi_buku_saat_dikembalikan']; ?></td>
            </tr>
            <tr>
                <td class="label">Denda</td>
                <td class="val"><?= $data['denda']; ?></td>
            </tr>
        <?php endif; ?>
        <tr>
            <td class="label">Status Peminjaman</td>
            <td class="val">
                <span class="badge <?= $sudahKembali ? 'badge-kembali' : 'badge-pinjam'; ?>">
                    <?= $sudahKembali ? 'Sudah Dikembalikan' : 'Sedang Dipinjam'; ?>
                </span>
            </td>
        </tr>
        <tr>
            <td class="label">Status Verifikasi</td>
            <td class="val"><?= $data['status_verifikasi']; ?></td>
        </tr>
        <tr>
            <td class="label">Waktu Transaksi</td>
            <td class="val"><?= date('d-m-Y H:i', strtotime($data['waktu_dibuat'])); ?></td>
        </tr>
    </table>

    <div class="footer-note">
        Tunjukkan kode bukti peminjaman ini kepada petugas perpustakaan.
    </div>
</div>

<div class="actions">
    <button onclick="window.print()" class="btn btn-print">Cetak / Simpan PDF</button>
    <a href="javascript:window.close()" class="btn btn-back">Tutup</a>
</div>

<?php if ($autoPrint) : ?>
    <script>
        window.addEventListener('load', function() {
            window.print();
        });
    </script>
<?php endif; ?>

</body>
</html>