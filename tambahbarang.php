<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Barang</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>
    <div class="container">
        <h3 class="title">Tambah Data Barang</h3>
        <form method="post" action="tambahbarangaksi.php" class="form">
            <div class="form-group">
                <label for="id_barang">ID Barang:</label>
                <input type="number" name="id_barang" id="id_barang" required>
            </div>
            <div class="form-group">
                <label for="nama">Nama Barang:</label>
                <input type="text" name="nama_barang" id="nama_barang" required>
            </div>
            <div class="form-group">
                <label for="nama">Harga Barang:</label>
                <input type="number" name="harga_barang" id="harga_barang" required>
            </div>
            <div class="form-group">
                <label for="nama">Deskripsi Barang:</label>
                <input type="text" name="deskripsi" id="deskripsi" required>
            </div>
            <div class="form-group">
                <label for="nama">Stok Barang:</label>
                <input type="text" name="stock" id="stock" required>
            </div>
            <button type="submit" class="btn">Submit</button>
        </form>
    </div>
</body>
</html>
