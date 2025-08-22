<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$login = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($login);

if ($cek > 0) {
    $data = mysqli_fetch_assoc($login);

    if ($data['role'] == "admin") {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = "admin";
        header("Location: admin.php");

    } else if ($data['role'] == "pegawai") {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = "pegawai";
        header("Location: pegawai.php");

    } else {
        header("Location: index.php?pesan=gagal");
    }
} else {
    header("Location: index.php?pesan=gagal");
}
?>
