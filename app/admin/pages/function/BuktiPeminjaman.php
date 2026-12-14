<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/../../../../config/koneksi.php";
/** @var mysqli $koneksi */

if (isset($_GET['act']) && $_GET['act'] == "verifikasi") {
    $id_bukti = (int) $_GET['id'];

    $sql = mysqli_query($koneksi, "UPDATE bukti_peminjaman SET status_verifikasi = 'Terverifikasi' WHERE id_bukti = '$id_bukti'");

    if ($sql) {
        $_SESSION['berhasil'] = "Bukti peminjaman berhasil diverifikasi !";
    } else {
        $_SESSION['gagal'] = "Gagal memverifikasi bukti peminjaman !";
    }
    header("location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

elseif (isset($_GET['act']) && $_GET['act'] == "verifikasi_kode") {
    $kode_bukti = trim($_POST['kodeBukti'] ?? '');

    $cek = mysqli_query($koneksi, "SELECT * FROM bukti_peminjaman WHERE kode_bukti = '$kode_bukti'");
    $data = mysqli_fetch_assoc($cek);

    if (!$data) {
        $_SESSION['gagal'] = "Kode bukti '$kode_bukti' tidak ditemukan !";
    } elseif ($data['status_verifikasi'] == 'Terverifikasi') {
        $_SESSION['gagal'] = "Kode bukti '$kode_bukti' sudah pernah diverifikasi sebelumnya !";
    } else {
        $sql = mysqli_query($koneksi, "UPDATE bukti_peminjaman SET status_verifikasi = 'Terverifikasi' WHERE kode_bukti = '$kode_bukti'");
        if ($sql) {
            $_SESSION['berhasil'] = "Kode bukti '$kode_bukti' berhasil diverifikasi !";
        } else {
            $_SESSION['gagal'] = "Terjadi kesalahan saat memverifikasi data !";
        }
    }
    header("location: " . $_SERVER['HTTP_REFERER']);
    exit;
}