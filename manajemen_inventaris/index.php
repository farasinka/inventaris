<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventaris Barang</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Sistem Manajemen Inventaris Barang</h1>
        <p class="text-muted">By : farras inka abbiyu 12 rpl 1</p>
    </div>

    <div class="row g-4">

        <!-- Card Barang -->
        <div class="col-md-6">
            <a href="barang/index.php" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <h3 class="card-title">Kelola Barang</h3>
                        <p class="text-muted">Tambah, edit, hapus dan lihat data barang.</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card Kategori -->
        <div class="col-md-6">
            <a href="kategori/index.php" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <h3 class="card-title">Kelola Kategori</h3>
                        <p class="text-muted">Kelola kategori untuk semua barang.</p>
                    </div>
                </div>
            </a>
        </div>

    </div>

</div>

</body>
</html>
