<?php
// Informasi koneksi database
$host = "localhost";        // Nama server
$user = "root";             // Username MySQL
$pass = "";                 // Password MySQL (kosong untuk XAMPP)
$db   = "inventaris";    // Nama database yang akan digunakan

// Membuat koneksi ke database
$conn = mysqli_connect($host, $user, $pass, $db);

// Mengecek apakah koneksi berhasil
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
