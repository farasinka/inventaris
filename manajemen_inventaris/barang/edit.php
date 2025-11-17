<?php 
include '../config/koneksi.php';

$id = $_GET['id'];

// Ambil data barang
$data = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang = $id");
$row = mysqli_fetch_assoc($data);

// Jika disimpan
if (isset($_POST['update'])) {

    $nama = $_POST['nama_barang'];
    $kategori = $_POST['id_kategori'];
    $stok = $_POST['jumlah_stok'];
    $harga = $_POST['harga_barang'];
    $tanggal = $_POST['tanggal_barang'];

    $update = mysqli_query($conn,
    "UPDATE barang SET 
        nama_barang='$nama',
        id_kategori='$kategori',
        jumlah_stok='$stok',
        harga_barang='$harga',
        tanggal_barang='$tanggal'
     WHERE id_barang = $id");

    if ($update) {
        header("Location: index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm">
        <div class="card-body">

            <h3 class="mb-4">Edit Barang</h3>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" 
                           value="<?= $row['nama_barang']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-control" required>

                        <?php 
                        $kategori = mysqli_query($conn, "SELECT * FROM kategori");
                        while ($k = mysqli_fetch_assoc($kategori)) {

                            $selected = ($k['id_kategori'] == $row['id_kategori']) ? "selected" : "";

                            echo "<option value='".$k['id_kategori']."' $selected>".$k['nama_kategori']."</option>";
                        }
                        ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Stok</label>
                    <input type="number" name="jumlah_stok" class="form-control" 
                           value="<?= $row['jumlah_stok']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Barang</label>
                    <input type="number" name="harga_barang" class="form-control" 
                           value="<?= $row['harga_barang']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="datetime-local" name="tanggal_barang" class="form-control" 
                           value="<?= date('Y-m-d\TH:i', strtotime($row['tanggal_barang'])); ?>" required>
                </div>

                <button type="submit" name="update" class="btn btn-success">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
