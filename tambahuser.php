<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data User</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>
    <div class="container">
        <h3 class="title">Tambah Data User</h3>
        <form method="post" action="tambahuseraksi.php" class="form">
            <div class="form-group">
                <label for="id_user">ID User:</label>
                <input type="number" name="id_user" id="id_user" required>
            </div>
            <div class="form-group">
                <label for="nama">Username:</label>
                <input type="text" name="username" id="username" required>
            </div>
            <div class="form-group">
                <label for="nama">Password:</label>
                <input type="text" name="password" id="password" required>
            </div>
            <div class="form-group">
                <label for="role">Role:</label>
                <select id="role" name="role" required>
                    <option value="">Pilih</option>
                    <option value="L">Admin</option>
                    <option value="P">Karyawan</option>
                </select>
            </div>
            <button type="submit" class="btn">Submit</button>
        </form>
    </div>
</body>
</html>
