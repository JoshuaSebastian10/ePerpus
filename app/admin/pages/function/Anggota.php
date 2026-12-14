<?php
session_start();
include "../../../../config/koneksi.php";
/** @var mysqli $koneksi */

if ($_GET['aksi'] == "tambah") {
    $kode_anggota = $_POST['kodeAnggota'];
    $nis = $_POST['nis'];
    $fullname = $_POST['namaLengkap'];
     $username = strtolower(trim($_POST['username']));
    $username = preg_replace('/[^a-z0-9]/', '', $username);
    $username1 = str_replace(' ', '', $username);
    $password = $_POST['password'];
    $kls = $_POST['kelas'];
    $kelas = $kls;
    $alamat = $_POST['alamat'];
    $verif = "Tidak";
    $role = "Anggota";
    $join_date = date('d-m-Y');

      $cekUserName = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username1'");

        if (mysqli_num_rows($cekUserName) > 0) {
            $_SESSION['gagal'] = "Pendaftaran Gagal, username sudah digunakan !";
             header("location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }

    $sql = "INSERT INTO user(kode_user,nis,fullname,username,password,kelas,alamat,verif,role,join_date)
        VALUES('" . $kode_anggota . "','" . $nis . "','" . $fullname . "','" . $username1 . "','" . $password . "','" . $kelas . "','" . $alamat . "','" . $verif . "','" . $role . "','" . $join_date . "')";
    $sql .= mysqli_query($koneksi, $sql);

    if ($sql) {
        $_SESSION['berhasil'] = "Anggota berhasil ditambahkan !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Anggota gagal ditambahkan !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
} else if ($_GET['aksi'] == "edit") {

    $id_user = $_POST['idUser'];
    $nis = htmlspecialchars($_POST['nis']);
    $nama_lengkap = htmlspecialchars(addslashes($_POST['namaLengkap']));
    $username = htmlspecialchars(strtolower($_POST['uSername']));
    $password = htmlspecialchars(trim($_POST['pAssword']));
    $kelas = htmlspecialchars(addslashes($_POST['kElas']));
    $alamat = htmlspecialchars(addslashes($_POST['aLamat']));

      $cekUserName = mysqli_query($koneksi, "
    SELECT * FROM user
    WHERE username = '$username'
");

if (mysqli_num_rows($cekUserName) > 0) {
    $_SESSION['gagal'] = "Username sudah digunakan oleh pengguna lain!";
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

    $query = "UPDATE user SET nis = '$nis', fullname = '$nama_lengkap', username = '$username', 
          password = '$password', kelas = '$kelas', alamat = '$alamat'";

    $query .= "WHERE id_user = '$id_user'";

    $sql = mysqli_query($koneksi, $query);

    if ($sql) {
        $_SESSION['berhasil'] = "Data anggota berhasil dirubah !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Data anggota gagal dirubah !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
} else if ($_GET['aksi'] == "hapus") {
    $id_user = $_GET['id'];

    $sql = mysqli_query($koneksi, "DELETE FROM user WHERE id_user = $id_user");

    if ($sql) {
        $_SESSION['berhasil'] = "Anggota berhasil di hapus !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Anggota gagal di hapus !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
}
