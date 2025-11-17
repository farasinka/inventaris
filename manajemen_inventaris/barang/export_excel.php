<?php
include '../config/koneksi.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=data_barang.xls");

echo "<table border='1'>
        <tr>
            <th>ID</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Tanggal</th>
        </tr>";

$query = mysqli_query($conn, 
"SELECT barang.*, kategori.nama_kategori 
 FROM barang 
 JOIN kategori ON barang.id_kategori = kategori.id_kategori");

while ($row = mysqli_fetch_assoc($query)) {
    echo "<tr>
            <td>{$row['id_barang']}</td>
            <td>{$row['nama_barang']}</td>
            <td>{$row['nama_kategori']}</td>
            <td>{$row['jumlah_stok']}</td>
            <td>{$row['harga_barang']}</td>
            <td>{$row['tanggal_barang']}</td>
          </tr>";
}

echo "</table>";
?>
