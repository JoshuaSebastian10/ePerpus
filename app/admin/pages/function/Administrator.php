<?php
session_start();
include "../../../../config/koneksi.php";
/** @var mysqli $koneksi */
include "Pesan.php";

if ($_GET['act'] == "tambah") {
    $fullname = $_POST['namaLengkap'];
    $username = $_POST['namaPengguna'];
    $password = $_POST['kataSandi'];
    $role = $_POST['role'];
    $join_date = date('d-m-Y');
    $verif = "Iya";
    $terakhir_login = null;

     $cekUserName = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username'");

        if (mysqli_num_rows($cekUserName) > 0) {
            $_SESSION['gagal'] = "Pendaftaran Gagal, username sudah digunakan !";
             header("location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }



    $query = mysqli_query($koneksi, "SELECT max(kode_user) as kodeTerakhir FROM user");
    $data = mysqli_fetch_array($query);
    $kodeTerakhir = $data['kodeTerakhir'];
    $urutan = (int) substr($kodeTerakhir, 3, 3);
    $urutan++;
    $huruf = "AP";
    $kodeFinal = $huruf . sprintf("%03s", $urutan);

    $sql = "INSERT INTO user(kode_user,fullname,username,password,verif,role,join_date,terakhir_login)
        VALUES('" . $kodeFinal . "','" . $fullname . "','" . $username . "','" . $password . "', '" . $verif . "','" . $role . "','" . $join_date . "','" . $terakhir_login . "')";
    $sql = mysqli_query($koneksi, $sql);

    if ($sql) {
        $_SESSION['berhasil'] = "Administrator berhasil ditambahkan !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Administrator gagal ditambahkan !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
} elseif ($_GET['act'] == "edit") {

    UpdateDataPesan();

    $id_admin = $_POST['id_admin'];
    $fullname = htmlspecialchars(addslashes($_POST['fullname']));
    $username = htmlspecialchars(strtolower($_POST['username']));
    $password = htmlspecialchars(addslashes($_POST['password']));

   $cekUserName = mysqli_query($koneksi, "
    SELECT * FROM user
    WHERE username = '$username'
    AND id_user != '$id_admin'
");

if (mysqli_num_rows($cekUserName) > 0) {
    $_SESSION['gagal'] = "Username sudah digunakan oleh pengguna lain!";
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

    $query = "UPDATE user SET fullname = '$fullname', username = '$username', password ='$password'";
    $query .= "WHERE id_user = '$id_admin'";
    $sql = mysqli_query($koneksi, $query);

    if ($sql) {
        $_SESSION['berhasil'] = "Data Administrator berhasil di edit !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Data Administrator gagal di edit !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
} elseif ($_GET['act'] == "hapus") {
    $id_admin = $_GET['id'];
     $userId = $_SESSION['id_user'];


     if($id_admin == $userId){
           $_SESSION['gagal'] = "Tidak dapat menghapus akun sendiri saat sedang login !";
        header("location: " . $_SERVER['HTTP_REFERER']);
        exit;
     }

    $query = mysqli_query($koneksi, "DELETE FROM user WHERE id_user = $id_admin");
   
   

    if ($query) {
        $_SESSION['berhasil'] = "Data Administrator berhasil dihapus !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Data Administrator gagal dihapus !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
}
