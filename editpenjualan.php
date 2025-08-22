<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Penjualan</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>
<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM penjualan WHERE id_transaksi= '$id'");
while ($isi = mysqli_fetch_array($data)) {
?>

    <div>
        <h3>Edit Data Penjualan</h3>
        <form method="post" action="editpenjualanaksi.php">
            <table>
                <tr>
                    <td>ID Pelanggan:</td>
                    <td>
                        <input type="hidden" name="id_transaksi" value="<?php echo $isi['id_transaksi']; ?>">
                        <input type="number" name="id_pelanggan" value="<?php echo $isi['id_pelanggan']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Tanggal Transaksi:</td>
                    <td>
                        <input type="date" name="tgl_transaksi" value="<?php echo $isi['tgl_transaksi']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Total Transaksi:</td>
                    <td>
                        <input type="number" name="total_transaksi" value="<?php echo $isi['total_transaksi']; ?>">
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" name="submit" value="Update Data">
                    </td>
                </tr>
            </table>
        </form>
    </div>

<?php
}
?>
</body>
</html>