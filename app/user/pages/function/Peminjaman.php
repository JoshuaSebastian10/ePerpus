<?php
session_start();
//------------------------------::::::::::::::::::::------------------------------\\
// Dibuat oleh FA Team di PT. Belajar Koding \\
//------------------------------::::::::::::::::::::------------------------------\\
include "../../../../config/koneksi.php";
     /** @var mysqli $koneksi */

if ($_GET['aksi'] == "pinjam") {

    if (empty($_POST['judulBuku'])) {
        $_SESSION['gagal'] = "Peminjaman buku gagal, Kamu belum memilih buku yang akan dipinjam !";
        header("location: " . $_SERVER['HTTP_REFERER']);
        exit;
    } elseif (empty($_POST['kondisiBukuSaatDipinjam'])) {
        $_SESSION['gagal'] = "Peminjaman buku gagal, Kamu belum memilih kondisi buku yang akan dipinjam !";
        header("location: " . $_SERVER['HTTP_REFERER']);
        exit;
    } else {

        include "Pemberitahuan.php";

        $nama_anggota = $_POST['namaAnggota'];
        $judul_buku = $_POST['judulBuku'];
        $tanggal_peminjaman = $_POST['tanggalPeminjaman'];
        $kondisi_buku_saat_dipinjam = $_POST['kondisiBukuSaatDipinjam'];
    $tanggal_pengembalian = "";
        $kondisi_buku_dikembalikan = "";
        $denda = "";

      $query = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE nama_anggota = '$nama_anggota' AND judul_buku = '$judul_buku' AND tanggal_pengembalian = ''");
        $cek = mysqli_num_rows($query);
        
    if ($cek > 0) {
            $_SESSION['gagal'] = "Peminjaman buku gagal, Kamu telah meminjam buku ini sebelumnya !";
            header("location: " . $_SERVER['HTTP_REFERER']);
            exit;
        } else {
            // 1. Insert ke tabel peminjaman
            $queryPinjam = "INSERT INTO peminjaman (nama_anggota, judul_buku, tanggal_peminjaman, tanggal_pengembalian, kondisi_buku_saat_dipinjam, kondisi_buku_saat_dikembalikan, denda)
                            VALUES ('$nama_anggota', '$judul_buku', '$tanggal_peminjaman', '$tanggal_pengembalian', '$kondisi_buku_saat_dipinjam', '$kondisi_buku_dikembalikan', '$denda')";
            $execPinjam = mysqli_query($koneksi, $queryPinjam);

            if ($execPinjam) {
            
                $id_peminjaman = mysqli_insert_id($koneksi);
                $kode_bukti = "BKT-" . date('Ymd') . "-" . str_pad($id_peminjaman, 4, '0', STR_PAD_LEFT);

                mysqli_query($koneksi, "INSERT INTO bukti_peminjaman (id_peminjaman, kode_bukti) VALUES ('$id_peminjaman', '$kode_bukti')");

                InsertPemberitahuanPeminjaman();

                $_SESSION['berhasil'] = "Peminjaman buku berhasil! Kode Bukti: $kode_bukti";
                header("location: " . $_SERVER['HTTP_REFERER']);
                exit;
            } else {
                $_SESSION['gagal'] = "Terjadi masalah dalam pengiriman data peminjaman !";
                header("location: " . $_SERVER['HTTP_REFERER']);
                exit;
            }
        }
    }
} elseif ($_GET['aksi'] == "pengembalian") {

    include "Pemberitahuan.php";

    $id_peminjaman = $_POST['idPeminjaman'];
    $tanggal_pengembalian = $_POST['tanggalPengembalian'];
    $kondisi_dikembalikan = $_POST['kondisiBukuSaatDikembalikan'];

    // 1. Tentukan denda
    $denda = "Tidak ada";
    if ($kondisi_dikembalikan == "Rusak") {
        $denda = "Rp 20.000";
    } elseif ($kondisi_dikembalikan == "Hilang") {
        $denda = "Rp 50.000";
    }

    $ambil = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman = '$id_peminjaman'");
    $row = mysqli_fetch_assoc($ambil);

    $nama_anggota = $row['nama_anggota'];
    $judul_buku = $row['judul_buku'];
    $kondisi_dipinjam = $row['kondisi_buku_saat_dipinjam'];
    $tanggal_peminjaman = $row['tanggal_peminjaman'];

    $queryInsert = "INSERT INTO pengembalian (nama_anggota, judul_buku, tanggal_pengembalian, kondisi_buku_saat_dipinjam, denda, kondisi_buku_saat_dikembalikan,tanggal_peminjaman)
                    VALUES ('$nama_anggota', '$judul_buku', '$tanggal_pengembalian', '$kondisi_dipinjam', '$denda', '$kondisi_dikembalikan','$tanggal_peminjaman')";
    $sqlInsert = mysqli_query($koneksi, $queryInsert);

    $queryUpdate = "UPDATE peminjaman SET 
                        tanggal_pengembalian = '$tanggal_pengembalian', 
                        kondisi_buku_saat_dikembalikan = '$kondisi_dikembalikan', 
                        denda = '$denda' 
                    WHERE id_peminjaman = '$id_peminjaman'";
    $sqlUpdate = mysqli_query($koneksi, $queryUpdate);

    if ($sqlInsert && $sqlUpdate) {
        InsertPemberitahuanPengembalian();

        $_SESSION['berhasil'] = "Pengembalian buku berhasil !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Pengembalian buku gagal !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
}
function UpdateDataPeminjaman()
{
    include "../../../../config/koneksi.php";

    $nama_lama = $_SESSION['fullname'];
    $nama_anggota = $_POST['Fullname'];

    // Mencari nama dalam database berdasarkan session nama lengkap
    $query1 = mysqli_query($koneksi, "SELECT * FROM user WHERE fullname = '$nama_lama'");
    $row = mysqli_fetch_assoc($query1);

    // membuat variable dari hasil query1
    $nama_lama = $row['fullname'];

    // Fungsi update nama anggota pada table peminjaman
    $query = "UPDATE peminjaman SET nama_anggota = '$nama_anggota'";
    $query .= "WHERE nama_anggota = '$nama_lama'";

    $sql = mysqli_query($koneksi, $query);
}
