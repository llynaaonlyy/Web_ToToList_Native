<?php
include 'koneksi.php';

$id_barang= $_POST['id_barang'];
$nama_barang = $_POST['nama_barang'];
$harga_barang = $_POST['harga_barang'];
$deskripsi = $_POST['deskripsi'];
$stock = $_POST['stock'];
mysqli_query($koneksi,"UPDATE barang SET nama_barang='$nama_barang',  harga_barang='$harga_barang', deskripsi='$deskripsi', stock='$stock' WHERE id_barang='$id_barang'");

header('location: barang.php');
?>