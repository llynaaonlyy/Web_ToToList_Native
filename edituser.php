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
$data = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user= '$id'");
while ($isi = mysqli_fetch_array($data)) {
?>
    <div class="container">
        <h3 class="title">Edit Data User</h3>
        <form method="post" action="edituseraksi.php" class="form">
            <div class="form-group">
                <label for="nama">Username:</label>
                <input type="hidden" name="id_user" value="<?php echo $isi['id_user']; ?>">
                <input type="text" name="username" value="<?php echo $isi['username']; ?>">
            </div>
            <div class="form-group">
                <label for="nama">Password:</label>
                <input type="text" name="password" value="<?php echo $isi['password']; ?>">
            </div>
            <div class="form-group">
                <label for="role">Role:</label>
                <select name="role" required>
                <option value="1" <?php if($isi['role'] == '1') echo 'selected'; ?>>Admin</option>
                <option value="2" <?php if($isi['role'] == '2') echo 'selected'; ?>>Karyawan</option>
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
