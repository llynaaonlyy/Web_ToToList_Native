<?php
include 'koneksi.php';

$id_user = $_POST['id_user'];
$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

mysqli_query($koneksi,"INSERT INTO user values('$id_user', '$username', '$password', '$role')");

header('location: user.php');
?>