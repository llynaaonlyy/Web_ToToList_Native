<?php
include 'koneksi.php';

$id_pelanggan= $_POST['id_pelanggan'];
$nama = $_POST['nama'];
$gender = $_POST['gender'];
mysqli_query($koneksi,"UPDATE pelanggan SET nama='$nama', gender='$gender' WHERE id_pelanggan='$id_pelanggan'");

header('location: pelanggan.php');
?>