<?php
include "koneksi.php";
?>
        <h3>DATA DETIL PENJUALAN</h3>

        <table border=1>
            <tr>
                <td>ID Transaksi Detil</td>
                <td>ID Transaksi</td>
                <td>ID Barang</td>
                <td>Jumlah Barang</td>
                <td>Harga Satuan</td>
            </tr>
            <?php
            $data = mysqli_query($koneksi, "SELECT * FROM detil_penjualan");
            while ($tampil = mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?php echo $tampil['id_transaksi_detil']; ?></td>
                    <td><?php echo $tampil['id_transaksi']; ?></td>
                    <td><?php echo $tampil['id_barang']; ?></td>
                    <td><?php echo $tampil['jml_barang']; ?></td>
                    <td><?php echo $tampil['harga_satuan']; ?></td>
                </tr>
                </tr>
                <?php 
            }
            ?>
        </table>