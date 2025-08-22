<?php
include 'koneksi.php';

// Ambil daftar barang dari database
$barangQuery = "SELECT * FROM barang";
$barangResult = $conn->query($barangQuery);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir</title>
</head>
<body>
    <h2>Transaksi Kasir</h2>
    <form action="tambah_transaksi.php" method="POST">
        ID Pelanggan: <input type="text" name="id_pelanggan" required><br><br>
        Pilih Barang: 
        <select name="id_barang">
            <?php while ($barang = $barangResult->fetch_assoc()) { ?>
                <option value="<?= $barang['id_barang'] ?>" data-harga="<?= $barang['harga_barang'] ?>">
                    <?= $barang['nama_barang'] ?> - Rp<?= $barang['harga_barang'] ?>
                </option>
            <?php } ?>
        </select><br><br>
        Jumlah: <input type="number" name="jumlah" min="1" required><br><br>
        <button type="submit">Tambah Transaksi</button>
    </form>

    <h2>Daftar Transaksi</h2>
    <table border="1">
        <tr>
            <th>ID Pelanggan</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Total Harga</th>
            <th>Aksi</th>
        </tr>
        <?php
        $transaksiQuery = "SELECT * FROM transaksi";
        $transaksiResult = $conn->query($transaksiQuery);

        while ($transaksi = $transaksiResult->fetch_assoc()) {
            echo "<tr>
                    <td>{$transaksi['id_pelanggan']}</td>
                    <td>{$transaksi['nama_barang']}</td>
                    <td>{$transaksi['jumlah']}</td>
                    <td>Rp{$transaksi['harga_barang']}</td>
                    <td>Rp{$transaksi['total_harga']}</td>
                    <td>
                        <a href='hapus_transaksi.php?id={$transaksi['id_transaksi']}'>Hapus</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>