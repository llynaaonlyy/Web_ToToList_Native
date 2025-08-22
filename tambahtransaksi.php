<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];

    // Ambil data barang dari database
    $barangQuery = "SELECT * FROM barang WHERE id_barang = $id_barang";
    $barangResult = $conn->query($barangQuery);
    $barang = $barangResult->fetch_assoc();

    $nama_barang = $barang['nama_barang'];
    $harga_barang = $barang['harga_barang'];
    $total_harga = $harga_barang * $jumlah;

    // Simpan transaksi ke dalam database
    $insertQuery = "INSERT INTO transaksi (id_pelanggan, id_barang, nama_barang, jumlah, harga_barang, total_harga)
                    VALUES ('$id_pelanggan', '$id_barang', '$nama_barang', '$jumlah', '$harga_barang', '$total_harga')";

    if ($conn->query($insertQuery) === TRUE) {
        echo "Transaksi berhasil ditambahkan!";
    } else {
        echo "Error: " . $conn->error;
    }
}

header("Location: index.php");
?>