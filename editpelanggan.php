<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pelanggan</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>
<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan= '$id'");
while ($isi = mysqli_fetch_array($data)) {
?>
    <div class="container">
        <h3 class="title">Edit Data Pelanggan</h3>
        <form method="post" action="editpelangganaksi.php" class="form">
            <div class="form-group">
                <label for="nama">Nama Pelanggan:</label>
                <input type="hidden" name="id_pelanggan" value="<?php echo $isi['id_pelanggan']; ?>">
                <input type="text" name="nama" value="<?php echo $isi['nama']; ?>">
            </div>
            <div class="form-group">
                <label for="gender">Gender:</label>
                <select name="gender" required>
                    <option value="L" <?php if($isi['gender'] == 'L') echo 'selected'; ?>>Laki-Laki</option>
                    <option value="P" <?php if($isi['gender'] == 'P') echo 'selected'; ?>>Perempuan</option>
            </select>
            </div>
            <button type="submit" class="btn">Update Data</button>
        </form>
    </div>
    <?php
}
?>
</body>
</html>
