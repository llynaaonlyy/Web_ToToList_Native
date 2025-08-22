<?php
include "koneksi.php";
?>

<style>
.main-content {
    margin-left: 280px;
    padding: 20px;
    max-width: 1000px;
    background: white;
    border-radius: 15px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    text-align: center;
}

.judul {
    color: white;
    background: linear-gradient(90deg, #ffb6c1, #ff4081);
    padding: 12px;
    border-radius: 8px;
    font-size: 20px;
    font-weight: bold;
    box-shadow: 0px 3px 6px rgba(0, 0, 0, 0.2);
}

.tabel {
    width: 100%;
    border-collapse: collapse;
    margin-top: 12px;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.1);
}

.tabel th {
    background: #ff4081;
    color: white;
    padding: 12px;
    text-transform: uppercase;
}

.tabel td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

.tabel tr:nth-child(even) {
    background: #f9f9f9;
}

.tabel tr:hover {
    background: rgba(255, 182, 193, 0.3);
    transition: 0.3s;
}

.tombol-tambah {
    background: linear-gradient(90deg, #ff4081, #dd2f6e);
    color: white;
    padding: 10px 15px;
    margin: 15px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
    display: inline-block;
    text-decoration: none;
}

.tombol-tambah:hover {
    background: #ff4081;
    transform: scale(1.05);
}

.tombol {
    background: linear-gradient(90deg, #ff4081, #dd2f6e);
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
    display: inline-block;
    text-decoration: none;
}

.tombol:hover {
    background: #ff4081;
    transform: scale(1.05);
}

/*Responsif*/
@media screen and (max-width: 768px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .main-content {
        margin-left: 0;
        width: 90%;
    }
}
</style>

<link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="stylee.css">

    <div class="sidebar">
        <div class="sidebar-brand">
        <h2>Luna Merchandise</h2>
        </div>

        <div class="sidebar-menu">
      <ul>
        <li>
          <a href="admin.php"><span class="las la-igloo"></span>
          <span>Dashboard</span></a>
        </li>
            <li>
            <a href="pelanggan.php"><span class="las la-users"></span>
            <span>Pelanggan</span></a>
            </li>
            <li>
            <a href="barang.php"><span class="las la-cubes"></span>
            <span>Barang</span></a>
            </li>
            <li>
            <a href=""><span class="las la-shopping-bag"></span>
            <span>Transaksi</span></a>
            </li>
            <li>
            <a href=""><span class="las la-file-alt"></span>
            <span>Laporan Transaksi</span></a>
            </li>
            <li>
            <a href="user.php"><span class="las la-user-circle"></span>
            <span>User</span></a>
            </li>
            <li>
            <a href="index.html"><span class="las la-sign-out-alt"></span>
            <span>LogOut</span></a>
            </li>
        </ul>
        </div>
    </div>

        <div class="main-content">
        <h3 class="judul">DATA PELANGGAN</h3>
        <a href="tambahpelanggan.php" class="tombol-tambah">Tambah Data</a>

        <table border="1" class="tabel">
            <tr>
                <th>ID Pelanggan</th>
                <th>Nama Pelanggan</th>
                <th>Gender</th>
                <th>Aksi</th>
            </tr>
            <?php
            $data = mysqli_query($koneksi, "SELECT * FROM pelanggan");
            while ($tampil = mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?php echo $tampil['id_pelanggan']; ?></td>
                    <td><?php echo $tampil['nama']; ?></td>
                    <td><?php echo $tampil['gender']; ?></td>
                    <td>
                        <a href="editpelanggan.php?id=<?php echo $tampil['id_pelanggan']; ?>" class="tombol">Edit</a>
                        <a href="deletepelanggan.php?id=<?php echo $tampil['id_pelanggan']; ?>" class="tombol">Hapus</a>
                    </td>
                </tr>
                <?php 
            }
            ?>
        </table>
        </div>