<?php
include "koneksi.php";
?>
        <h3>DATA PENJUALAN</h3>
        <a href="tambahpenjualan.php">Tambah Data</a>

        <table border=1>
            <tr>
                <td>ID Transaksi</td>
                <td>ID Pelanggan</td>
                <td>Tanggal Transaksi</td>
                <td>Total Transaksi</td>
                <td>Aksi </td>
            </tr>
            <?php
            $data = mysqli_query($koneksi, "SELECT * FROM penjualan");
            while ($tampil = mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?php echo $tampil['id_transaksi']; ?></td>
                    <td><?php echo $tampil['id_pelanggan']; ?></td>
                    <td><?php echo $tampil['tgl_transaksi']; ?></td>
                    <td><?php echo $tampil['total_transaksi']; ?></td>
                    <td>
                        <a href="deletepenjualan.php?id=<?php echo $tampil['id_transaksi']; ?>">Hapus</a>
                        <a href="editpenjualan.php?id=<?php echo $tampil['id_transaksi']; ?>">Edit</a>
                </td>
                </tr>
                </tr>
                <?php 
            }
            ?>
        </table>