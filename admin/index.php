<?php
session_start();
include '../config/koneksi.php';

/** @var mysqli $conn */

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login/login.php");
    exit;
}

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
if ($result === false) {
    error_log('DB query error (admin/index.php): ' . mysqli_error($conn));
    $products = [];
} elseif (mysqli_num_rows($result) > 0) {
    $raw = mysqli_fetch_all($result, MYSQLI_ASSOC);
    $products = [];
    foreach ($raw as $r) {
        $products[] = array_change_key_case($r, CASE_LOWER);
    }
} else {
    $products = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Toko Radit</title>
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

    <main class="container admin-panel">
        <section class="admin-section">
            <div class="section-header">
                <h2>Manajemen Produk</h2>
                <a href="tambah_produk.php" class="btn btn-success">+ Tambah Produk</a>
            </div>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($products) === 0): ?>
                        <tr>
                            <td colspan="6" style="text-align:center; padding:20px;">Tidak ada produk.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['id']); ?></td>
                                <td><?php echo htmlspecialchars($product['nama_produk']); ?></td>
                                <td>Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></td>
                                <td><?php echo htmlspecialchars(substr($product['deskripsi'], 0, 50)); ?>...</td>
                                <?php
                                    $imgFile = __DIR__ . '/../assets/images/' . ($product['gambar'] ?? '');
                                    if (!empty($product['gambar']) && file_exists($imgFile)) {
                                        $imgSrc = '../assets/images/' . rawurlencode($product['gambar']);
                                    } else {
                                        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50"><rect width="100%" height="100%" fill="#eeeeee"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" font-size="10" fill="#888">No Img</text></svg>';
                                        $imgSrc = 'data:image/svg+xml;utf8,' . rawurlencode($svg);
                                    }
                                ?>
                                <td><img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($product['nama_produk']); ?>" style="max-width: 50px;"></td>
                                <td>
                                    <a href="edit_produk.php?id=<?php echo urlencode($product['id']); ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="hapus_produk.php?id=<?php echo urlencode($product['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Toko Radit Admin Panel.</p>
        </div>
    </footer>

    <script src="../assets/script.js"></script>
</body>
</html>
