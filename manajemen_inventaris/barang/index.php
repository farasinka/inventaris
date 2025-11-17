<?php 
include '../config/koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Barang</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link rel="stylesheet" 
          href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4 fw-bold">Daftar Barang</h2>

    <!-- ============ NOTIFIKASI CRUD ============ -->
    <?php if (isset($_GET['msg']) && $_GET['msg'] == "success") : ?>
        <div class="alert alert-success alert-dismissible fade show">
            Data berhasil diproses!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <!-- ========================================= -->

    <!-- Tombol Kembali -->
    <a href="../index.php" class="btn btn-secondary mb-3">← Kembali ke Menu Utama</a>

    <!-- Tombol Tambah -->
    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Barang</a>

    <!-- Tombol Export Excel -->
    <a href="export_excel.php" class="btn btn-success mb-3">📥 Export Excel</a>




    <!-- Tabel Barang -->
    <div class="table-responsive">
        <table id="tabelBarang" class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Jumlah Stok</th>
                    <th>Harga</th>
                    <th>Tanggal Masuk</th>
                    <th width="150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
               <?php 
                $o = 1;
              $data = mysqli_query($conn,
           "SELECT barang.*, kategori.nama AS nama_kategori
               FROM barang
                  JOIN kategori ON barang.kategori_id = kategori.id
                     ORDER BY barang.id DESC");

                while ($row = mysqli_fetch_assoc($data)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['nama_barang']; ?></td>
                    <td><?= $row['nama_kategori']; ?></td>
                    <td><?= $row['jumlah_stok']; ?></td>
                    <td>Rp <?= number_format($row['harga_barang'], 0, ',', '.'); ?></td>
                    <td><?= $row['tanggal_barang']; ?></td>

                    <td>
                        <a href="edit.php?id=<?= $row['id_barang']; ?>" class="btn btn-warning btn-sm">Edit</a>

                        <a href="hapus.php?id=<?= $row['id_barang']; ?>" 
                            onclick="return confirm('Yakin hapus barang ini?')" 
                            class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>

        </table>
    </div>

</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Inisialisasi DataTables -->
<script>
$(document).ready(function() {
    $('#tabelBarang').DataTable({
        "pageLength": 5,          // jumlah baris per halaman
        "lengthMenu": [5, 10, 25, 50, 100],
        "language": {
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "zeroRecords": "Tidak ada data ditemukan",
            "info": "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
            "infoEmpty": "Tidak ada data tersedia",
            "infoFiltered": "(difilter dari _MAX_ total data)",
            "search": "Cari:",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "→",
                "previous": "←"
            }
        }
    });
});
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
