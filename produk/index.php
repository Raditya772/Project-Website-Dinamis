<?php
session_start();
include '../config/koneksi.php';

/** @var mysqli $conn */

// Ambil semua produk
$sql = "SELECT * FROM products ORDER BY Id DESC";
$result = mysqli_query($conn, $sql);
$products = [];
if ($result && mysqli_num_rows($result) > 0) {
    $raw = mysqli_fetch_all($result, MYSQLI_ASSOC);
    foreach ($raw as $r) {
        $products[] = array_change_key_case($r, CASE_LOWER);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk - Toko Radit</title>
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
        <section class="products-section">
            <h2>Daftar Semua Produk</h2>
            
            <?php if (empty($products)): ?>
                <p class="no-products">Belum ada produk tersedia.</p>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <?php
                                    $img = $product['gambar'] ?? '';
                                    $imgFile = __DIR__ . '/../assets/images/' . $img;
                                    if (!empty($img) && file_exists($imgFile)) {
                                        $imgSrc = '../assets/images/' . rawurlencode($img);
                                    } else {
                                        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="300" height="200"><rect width="100%" height="100%" fill="#f3f4f6"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" font-size="14" fill="#888">No Image</text></svg>';
                                        $imgSrc = 'data:image/svg+xml;utf8,' . rawurlencode($svg);
                                    }
                                ?>
                                <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($product['nama_produk'] ?? ''); ?>">
                            </div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['nama_produk'] ?? ''); ?></h3>
                                <p class="product-description"><?php echo htmlspecialchars(substr($product['deskripsi'] ?? '', 0, 100)); ?>...</p>
                                <p class="product-price">Rp <?php echo number_format((int)($product['harga'] ?? 0), 0, ',', '.'); ?></p>
                                <a href="detail.php?id=<?php echo urlencode($product['id'] ?? ''); ?>" class="btn btn-primary">Lihat Detail</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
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
