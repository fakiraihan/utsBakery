<?php
session_start();
include 'functions.php';

// Redirect jika pengguna belum login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Ambil user_id dari session
$cart = getCartByUserId($user_id);

// Handle penambahan produk ke keranjang
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['action'])) {
    if ($_GET['action'] == 'add') {
        $product_id = $_GET['produk'];
        $jumlah = $_GET['jumlah'] ?? 1; // Default jumlah = 1 jika tidak diset
        addToCart($user_id, $product_id, $jumlah);
        header("Location: cart.php");
        exit();
    }
}

// Handle removal of items from cart
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['action'])) {
    if ($_GET['action'] == 'add') {
        $product_id = $_GET['produk'];
        $jumlah = $_GET['jumlah'] ?? 1;
        addToCart($user_id, $product_id, $jumlah);
        header("Location: cart.php");
        exit();
    } else if ($_GET['action'] == 'remove' && isset($_GET['id'])) {
        removeFromCart($_GET['id']);
        header("Location: cart.php");
        exit();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="home.php">GoGo Bakery</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang</a></li>
                </ul>
                <div class="d-flex">
                    <span class="me-3">Selamat Datang, <?= $_SESSION['username'] ?? 'Guest' ?>!</span>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mt-5">
        <h3>Keranjang Belanja</h3>
        <?php if (empty($cart)): ?>
            <p>Keranjang Anda kosong. <a href="home.php">Kembali Belanja</a></p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $item): ?>
                        <tr>
                            <td><?= $item['nama'] ?></td>
                            <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                            <td><?= $item['jumlah'] ?></td>
                            <td>Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.') ?></td>
                            <td>
                                <a href="cart.php?action=remove&id=<?= $item['id'] ?>" class="btn btn-danger">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a href="checkout.php" class="btn btn-success">Checkout</a>
        <?php endif; ?>
    </main>
</body>
</html>