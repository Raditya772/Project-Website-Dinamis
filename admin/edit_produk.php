<?php
session_start();
include '../config/koneksi.php';

/** @var mysqli $conn */


if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login/login.php");
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$sql = "SELECT * FROM products WHERE Id={$id}";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);
if ($product) {
    $product = array_change_key_case($product, CASE_LOWER);
}

if (!$product) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $harga = (int) $_POST['harga'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $gambar = $product['gambar'] ?? '';

    if (!empty($_FILES['gambar']['name']) && is_uploaded_file($_FILES['gambar']['tmp_name'])) {
        $gambar = basename($_FILES['gambar']['name']);
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, __DIR__ . "/../assets/images/" . $gambar);
    }

    $sql = "UPDATE products SET nama_produk='$nama', harga='$harga', deskripsi='$deskripsi', gambar='$gambar' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Toko Radit</title>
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
            <h2>Edit Produk</h2>
            <form method="POST" enctype="multipart/form-data" class="form">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id'] ?? ''); ?>">
                
                <div class="form-group">
                    <label for="nama_produk">Nama Produk:</label>
                    <input type="text" id="nama_produk" name="nama_produk" value="<?php echo htmlspecialchars($product['nama_produk'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="harga">Harga:</label>
                    <input type="number" id="harga" name="harga" value="<?php echo htmlspecialchars($product['harga'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi:</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" required><?php echo htmlspecialchars($product['deskripsi'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="gambar">Gambar (Kosongkan jika tidak diubah):</label>
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                    <?php if (!empty($product['gambar'])): ?>
                        <p>Gambar : <img src="../assets/images/<?php echo htmlspecialchars($product['gambar']); ?>" style="max-width: 100px;"></p>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" name="update" class="btn btn-success">Update Produk</button>
                    <button type="button" class="btn btn-secondary" onclick="history.back()">Kembali</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>Toko Radit</p>
        </div>
    </footer>

    <script src="../assets/script.js"></script>
</body>
</html>