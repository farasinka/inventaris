<?php 
include '../config/koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Kategori</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link rel="stylesheet" 
          href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Daftar Kategori Barang</h2>

    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Kategori</a>
    <a href="../index.php" class="btn btn-secondary mb-3">← Kembali ke Menu Utama</a>


    <!-- Tabel -->
    <table id="tabelKategori" class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Tanggal Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id DESC");

            while ($row = mysqli_fetch_assoc($query)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['deskripsi']; ?></td>
                <td><?= $row['tanggal_dibuat'];  ?></td>
                <td>
                   <td>
    <a href="edit.php?id=<?= $row['id_kategori']; ?>" class="btn btn-warning btn-sm">
        Edit
    </a>

    <a href="hapus.php?id=<?= $row['id_kategori']; ?>" class="btn btn-danger btn-sm"
       onclick="return confirm('Hapus kategori ini?');">
        Hapus
    </a>
</td>
               </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Inisialisasi DataTables -->
<script>
$(document).ready(function() {
    $('#tabelKategori').DataTable();
});
</script>

</body>
</html>
