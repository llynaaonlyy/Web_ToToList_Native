<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data User</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>
<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang= '$id'");
while ($isi = mysqli_fetch_array($data)) {
?>
    <div class="container">
        <h3 class="title">Edit Data Barang</h3>
        <form method="post" action="editbarangaksi.php" class="form">
            <div class="form-group">
                <label for="nama">Nama Barang:</label>
                <input type="hidden" name="id_barang" value="<?php echo $isi['id_barang']; ?>">
                <input type="text" name="nama_barang" value="<?php echo $isi['nama_barang']; ?>">
            </div>
            <div class="form-group">
                <label for="nama">Harga Barang:</label>
                <input type="number" name="harga_barang" value="<?php echo $isi['harga_barang']; ?>">
            </div>
            <div class="form-group">
                <label for="nama">Deskripsi Barang:</label>
                <input type="text" name="deskripsi" value="<?php echo $isi['deskripsi']; ?>">
            </div>
            <div class="form-group">
                <label for="nama">Stok Barang:</label>
                <input type="number" name="stock" value="<?php echo $isi['stock']; ?>">
            </div>
            <button type="submit" class="btn">Update Data</button>
        </form>
    </div>
    <?php
}
?>
</body>
</html>
