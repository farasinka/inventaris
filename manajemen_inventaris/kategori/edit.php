<?php
include '../config/koneksi.php';

// Ambil id kategori dari URL
$id = $_GET['id'];

// Ambil data kategori berdasarkan id
$data = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori = $id");
$row = mysqli_fetch_assoc($data);

// Jika tombol simpan ditekan
if (isset($_POST['update'])) {

    $nama = $_POST['nama_kategori'];
    $deskripsi = $_POST['deskripsi'];

    // Update data
    $update = mysqli_query($conn, "UPDATE kategori SET 
                                    nama_kategori='$nama',
                                    deskripsi='$deskripsi'
                                   WHERE id_kategori = $id");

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
    <title>Edit Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="mb-4">Edit Kategori</h3>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" 
                           value="<?= $row['nama_kategori']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"><?= $row['deskripsi']; ?></textarea>
                </div>

                <button type="submit" name="update" class="btn btn-success">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>

</body>
</html>
