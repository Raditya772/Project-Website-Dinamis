<?php
session_start();
include '../config/koneksi.php';

/** @var mysqli $conn */

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login/login.php");
    exit;
}

$error = '';
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    if ($gambar) {
        move_uploaded_file($tmp, "../assets/images/" . $gambar);
    }

    $sql = "INSERT INTO products (nama_produk, harga, deskripsi, gambar) VALUES ('$nama','$harga','$deskripsi','$gambar')";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        $error = 'Gagal menambah produk: ' . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Toko Radit</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <h1>Admin - Toko Radit</h1>
            </div>
            <ul class="navbar-menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><strong><?php echo $_SESSION['user']['nama']; ?></strong></li>
                <li><a href="../login/logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <section class="form-section">
            <h2>Tambah Produk</h2>
            <?php if ($error): ?>
                <p class="error-message"><?php echo $error; ?></p>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data" class="form">
                <div class="form-group">
                    <label for="nama_produk">Nama Produk:</label>
                    <input type="text" id="nama_produk" name="nama_produk" required>
                </div>
                <div class="form-group">
                    <label for="harga">Harga:</label>
                    <input type="number" id="harga" name="harga" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi:</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" required></textarea>
                </div>
                <div class="form-group">
                    <label for="gambar">Gambar:</label>
                    <input type="file" id="gambar" name="gambar" accept="image/*" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="simpan" class="btn btn-success">Simpan Produk</button>
                    <button type="button" class="btn btn-secondary" onclick="history.back()">Kembali</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Toko Radit Admin Panel.</p>
        </div>
    </footer>
</body>
</html>

