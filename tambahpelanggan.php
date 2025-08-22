<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Pelanggan</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>
    <div class="container">
        <h3 class="title">Tambah Data Pelanggan</h3>
        <form method="post" action="tambahpelangganaksi.php" class="form">
            <div class="form-group">
                <label for="id_pelanggan">ID Pelanggan:</label>
                <input type="number" name="id_pelanggan" id="id_pelanggan" required>
            </div>
            <div class="form-group">
                <label for="nama">Nama Pelanggan:</label>
                <input type="text" name="nama" id="nama" required>
            </div>
            <div class="form-group">
                <label for="gender">Gender:</label>
                <select id="gender" name="gender" required>
                    <option value="">Pilih</option>
                    <option value="L">Laki-Laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <button type="submit" class="btn">Submit</button>
        </form>
    </div>
</body>
</html>
