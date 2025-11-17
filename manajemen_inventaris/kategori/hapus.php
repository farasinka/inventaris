<?php
include '../config/koneksi.php';

$id = $_GET['id'];

// Query hapus
$delete = mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = $id");

// Kembali ke halaman utama
header("Location: index.php");
?>
