<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id_transaksi = $_GET['id'];
    $deleteQuery = "DELETE FROM transaksi WHERE id_transaksi = $id_transaksi";

    if ($conn->query($deleteQuery) === TRUE) {
        echo "Transaksi berhasil dihapus!";
    } else {
        echo "Error: " . $conn->error;
    }
}

header("Location: index.php");
?>