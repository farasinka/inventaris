<?php
include '../config/koneksi.php';

// Nama file yang akan di-download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=data_barang.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Header tabel Excel
echo "
<table border='1'>
    <tr style='background-color:#d3d3d3; font-weight:bold;'>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Jumlah Stok</th>
        <th>Harga Barang</th>
        <th>Tanggal Masuk</th>
    </tr>
";

// Ambil data dari database
$no = 1;
$query = mysqli_query($conn, 
"SELECT barang.*, kategori.nama_kategori 
 FROM barang 
 JOIN kategori ON barang.id_kategori = kategori.id_kategori
 ORDER BY barang.id_barang DESC");

while ($row = mysqli_fetch_assoc($query)) {

    echo "
    <tr>
        <td>".$no++."</td>
        <td>".$row['nama_barang']."</td>
        <td>".$row['nama_kategori']."</td>
        <td>".$row['jumlah_stok']."</td>
        <td>".$row['harga_barang']."</td>
        <td>".$row['tanggal_barang']."</td>
    </tr>
    ";
}

echo "</table>";
?>
