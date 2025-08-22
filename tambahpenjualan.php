<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Penjualan</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>
    <h3>Tambah Data Penjualan</h3>
    <form method="post" action="tambahpenjualanaksi.php">
        <table>
            <tr>
                <td>ID Transaksi:</td>
                <td><input type="number" name="id_transaksi" required></td>
            </tr>
            <tr>
                <td>ID Pelanggan:</td>
                <td><input type="number" name="id_pelanggan" required></td>
            </tr>
            <tr>
                <td>Tanggal Transaksi:</td>
                <td><input type="date" name="tgl_transaksi"  required></td>
            </tr>
            <tr>
                <td>Total Transaksi:</td>
                <td><input type="number" name="total_transaksi"  required></td>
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
