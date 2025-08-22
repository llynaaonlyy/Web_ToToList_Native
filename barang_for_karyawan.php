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
    <link rel="stylesheet" href="stylee.css" type="text/css">

    <div class="sidebar">
        <div class="sidebar-brand">
        <h2>Luna Merchandise</h2>
        </div>

        <div class="sidebar-menu">
      <ul>
        <li>
          <a href="karyawan.php"><span class="las la-igloo"></span>
          <span>Dashboard</span></a>
        </li>
            <li>
            <a href="pelanggan_for_karyawan.php"><span class="las la-users"></span>
            <span>Pelanggan</span></a>
            </li>
            <li>
            <a href="barang_for_karyawan.php"><span class="las la-cubes"></span>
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
            <a href="index.html"><span class="las la-sign-out-alt"></span>
            <span>LogOut</span></a>
            </li>
        </ul>
        </div>
    </div>

    <div class="main-content">
    <h3 class="judul">DATA BARANG</h3>
    <table border="1" class="tabel">
        <tr>
            <th>ID Barang</th>
            <th>Nama Barang</th>
            <th>Harga Barang</th>
            <th>Stock</th>
        </tr>
    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM barang");
    while ($tampil = mysqli_fetch_array($data)) {
    ?>
        <tr>
            <td><?php echo $tampil['id_barang']; ?></td>
            <td><?php echo $tampil['nama_barang']; ?></td>
            <td><?php echo $tampil['harga_barang']; ?></td>
            <td><?php echo $tampil['stock']; ?></td>
        </tr>
    <?php 
    }
    ?>
</table>
</div>
