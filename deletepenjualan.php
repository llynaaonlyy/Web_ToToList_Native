<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_transaksi='$id'");

header('location: penjualan.php');
?>