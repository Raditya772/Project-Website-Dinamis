<?php
session_start();
include '../config/koneksi.php';

/** @var mysqli $conn */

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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['nama_produk'] ?? ''); ?> - Toko Radit</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <h1>Toko Radit</h1>
            </div>
            <ul class="navbar-menu">
                <li><a href="../index.php">Beranda</a></li>
                <li><a href="index.php">Produk</a></li>
                <?php if (isset($_SESSION['user'])): ?>
                    <li><strong><?php echo $_SESSION['user']['nama']; ?></strong></li>
                    <li><a href="../login/logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="../login/login.php">Login</a></li>
                    <li><a href="../login/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="container">
        <section class="product-detail">
            <div class="product-detail-container">
                <div class="product-image-large">
                    <?php
                        $img = $product['gambar'] ?? '';
                        $imgFile = __DIR__ . '/../assets/images/' . $img;
                        if (!empty($img) && file_exists($imgFile)) {
                            $imgSrc = '../assets/images/' . rawurlencode($img);
                        } else {
                            $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300"><rect width="100%" height="100%" fill="#f3f4f6"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" font-size="18" fill="#888">No Image</text></svg>';
                            $imgSrc = 'data:image/svg+xml;utf8,' . rawurlencode($svg);
                        }
                    ?>
                    <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($product['nama_produk'] ?? ''); ?>">
                </div>
                <div class="product-details">
                    <h1><?php echo htmlspecialchars($product['nama_produk'] ?? ''); ?></h1>
                    <p class="product-price-large">Rp <?php echo number_format((int)($product['harga'] ?? 0), 0, ',', '.'); ?></p>
                    
                    <div class="product-description-full">
                        <h3>Deskripsi Produk</h3>
                        <p><?php echo nl2br(htmlspecialchars($product['deskripsi'] ?? '')); ?></p>
                    </div>

                    <div class="product-actions">
                        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] != 'admin'): ?>
                            <button onclick="addToCart(<?php echo (int)($product['id'] ?? 0); ?>)" class="btn btn-success btn-large">Tambah ke Keranjang</button>
                        <?php else: ?>
                            <p class="info-text">Silakan login untuk membeli produk ini.</p>
                            <a href="../login/login.php" class="btn btn-primary btn-large">Login</a>
                        <?php endif; ?>
                    </div>

                    <a href="index.php" class="btn btn-secondary">Kembali ke Produk</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Toko Radit. Semua hak dilindungi.</p>
        </div>
    </footer>

    <script src="../assets/script.js"></script>
</body>
</html>
