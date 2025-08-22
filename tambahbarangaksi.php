<?php
include 'koneksi.php';

$id_barang = $_POST['id_barang'];
$nama_barang = $_POST['nama_barang'];
$harga_barang = $_POST['harga_barang'];
$deskripsi = $_POST['deskripsi'];
$stock = $_POST['stock'];

mysqli_query($koneksi,"INSERT INTO barang (id_barang, nama_barang, harga_barang, deskripsi, stock) 
VALUES ('$id_barang', '$nama_barang', '$harga_barang', '$deskripsi', '$stock')");


header('location: barang.php');
?>
