<?php 
include '../config/koneksi.php';

$errors = [];
$success = "";
$nama = "";
$kategori = "";
$stok = "";
$harga = "";
$tanggal = "";

// Jika disubmit
if (isset($_POST['simpan'])) {

    // Ambil input
    $nama     = trim($_POST['nama_barang']);
    $kategori = $_POST['id_kategori'];
    $stok     = $_POST['jumlah_stok'];
    $harga    = $_POST['harga_barang'];
    $tanggal  = $_POST['tanggal_barang'];

    // ===========================
    // VALIDASI FORM
    // ===========================

    // Validasi Nama Barang
    if ($nama == "") {
        $errors[] = "Nama barang tidak boleh kosong!";
    }

    // Validasi kategori
    if ($kategori == "") {
        $errors[] = "Silakan pilih kategori barang!";
    }

    // Validasi stok
    if ($stok === "" || !is_numeric($stok)) {
        $errors[] = "Jumlah stok harus berupa angka!";
    } elseif ($stok < 0) {
        $errors[] = "Jumlah stok tidak boleh negatif!";
    }

    // Validasi harga
    if ($harga === "" || !is_numeric($harga)) {
        $errors[] = "Harga barang harus berupa angka!";
    } elseif ($harga < 0) {
        $errors[] = "Harga barang tidak boleh negatif!";
    }

    // Validasi tanggal
    if ($tanggal == "") {
        $errors[] = "Tanggal masuk tidak boleh kosong!";
    } elseif (!strtotime($tanggal)) {
        $errors[] = "Format tanggal tidak valid!";
    }

    // Jika tidak ada error → simpan
    if (empty($errors)) {

        $query = mysqli_query($conn, 
        "INSERT INTO barang (nama_barang, id_kategori, jumlah_stok, harga_barang, tanggal_barang)
         VALUES ('$nama', '$kategori', '$stok', '$harga', '$tanggal')");

        if ($query) {
            // NOTIFIKASI BERHASIL
            $success = "Barang berhasil ditambahkan!";
        }
    }
}
?>

<!-- TAMBAHAN: NOTIFIKASI ERROR / SUCCESS DITAMPILKAN DI SINI -->
<?php if (!empty($errors)) : ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $err) : ?>
                <li><?= $err; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($success != "") : ?>
    <div class="alert alert-success">
        <?= $success; ?>
    </div>

    <!-- Redirect otomatis ke index barang setelah 1,5 detik -->
    <script>
        setTimeout(function () {
            window.location.href = "index.php";
        }, 1500);
    </script>
<?php endif; ?>
<?php 
include '../config/koneksi.php';

$errors = [];
$success = "";
$nama = "";
$kategori = "";
$stok = "";
$harga = "";
$tanggal = "";

// Jika disubmit
if (isset($_POST['simpan'])) {

    // Ambil input
    $nama     = trim($_POST['nama_barang']);
    $kategori = $_POST['id_kategori'];
    $stok     = $_POST['jumlah_stok'];
    $harga    = $_POST['harga_barang'];
    $tanggal  = $_POST['tanggal_barang'];

    // ===========================
    // VALIDASI FORM
    // ===========================

    // Validasi Nama Barang
    if ($nama == "") {
        $errors[] = "Nama barang tidak boleh kosong!";
    }

    // Validasi kategori
    if ($kategori == "") {
        $errors[] = "Silakan pilih kategori barang!";
    }

    // Validasi stok
    if ($stok === "" || !is_numeric($stok)) {
        $errors[] = "Jumlah stok harus berupa angka!";
    } elseif ($stok < 0) {
        $errors[] = "Jumlah stok tidak boleh negatif!";
    }

    // Validasi harga
    if ($harga === "" || !is_numeric($harga)) {
        $errors[] = "Harga barang harus berupa angka!";
    } elseif ($harga < 0) {
        $errors[] = "Harga barang tidak boleh negatif!";
    }

    // Validasi tanggal
    if ($tanggal == "") {
        $errors[] = "Tanggal masuk tidak boleh kosong!";
    } elseif (!strtotime($tanggal)) {
        $errors[] = "Format tanggal tidak valid!";
    }

    // Jika tidak ada error → simpan
    if (empty($errors)) {

        $query = mysqli_query($conn, 
        "INSERT INTO barang (nama_barang, id_kategori, jumlah_stok, harga_barang, tanggal_barang)
         VALUES ('$nama', '$kategori', '$stok', '$harga', '$tanggal')");

        if ($query) {
            // NOTIFIKASI BERHASIL
            $success = "Barang berhasil ditambahkan!";
        }
    }
}
?>

<!-- TAMBAHAN: NOTIFIKASI ERROR / SUCCESS DITAMPILKAN DI SINI -->
<?php if (!empty($errors)) : ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $err) : ?>
                <li><?= $err; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($success != "") : ?>
    <div class="alert alert-success">
        <?= $success; ?>
    </div>

    <!-- Redirect otomatis ke index barang setelah 1,5 detik -->
    <script>
        setTimeout(function () {
            window.location.href = "index.php";
        }, 1500);
    </script>
<?php endif; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">

            <h3 class="mb-4">Tambah Barang</h3>

            <!-- Tampilkan pesan error -->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $e): ?>
                            <li><?= $e ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" 
                           value="<?= htmlspecialchars($nama) ?>"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>

                        <?php 
                        $kategori_data = mysqli_query($conn, "SELECT * FROM kategori");
                        while ($k = mysqli_fetch_assoc($kategori_data)) {

                            $selected = ($kategori == $k['id_kategori']) ? "selected" : "";

                            echo "<option value='".$k['id_kategori']."' $selected>".$k['nama_kategori']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Stok</label>
                    <input type="number" name="jumlah_stok" 
                           value="<?= htmlspecialchars($stok) ?>"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Barang</label>
                    <input type="number" name="harga_barang" 
                           value="<?= htmlspecialchars($harga) ?>"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="datetime-local" name="tanggal_barang" 
                           value="<?= htmlspecialchars($tanggal) ?>"
                           class="form-control" required>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
