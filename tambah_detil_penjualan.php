<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Detil Penjualan</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>
    <h3>Tambah Data Detil Penjualan</h3>
    <form method="post" action="tambah_detil_penjualan_aksi.php">
        <table>
            <tr>
                <td>ID Transaksi Detil:</td>
                <td><input type="number" name="id_transaksi_detil" required></td>
            </tr>
            <tr>
                <td>ID Transaksi:</td>
                <td><input type="number" name="id_transaksi" required></td>
            </tr>
            <tr>
                <td>ID Barang:</td>
                <td><input type="number" name="id_barang"  required></td>
            </tr>
            <tr>
                <td>Jumlah Barang:</td>
                <td><input type="number" name="jml_barang"  required></td>
            </tr>
            <tr>
                <td>Harga Satuan:</td>
                <td><input type="number" name="harga_satuan"  required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit">Submit</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
