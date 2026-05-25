<?php
session_start();
include '../config/koneksi.php';

/** @var mysqli $conn */

// Cek authentikasi
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login/login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

// Ambil data produk untuk menghapus gambar
$sql = "SELECT gambar FROM products WHERE id=$id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if ($product) {
    // Hapus gambar dari folder
    if (file_exists("../assets/images/" . $product['gambar'])) {
        unlink("../assets/images/" . $product['gambar']);
    }

    // Hapus data dari database
    $delete_sql = "DELETE FROM products WHERE id=$id";
    if (mysqli_query($conn, $delete_sql)) {
        header("Location: index.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
}
?>