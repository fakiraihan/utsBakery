<?php
session_start();
include 'functions.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$cart = getCartByUserId($user_id);

$total_harga = 0;
foreach ($cart as $item) {
    $total_harga += $item['harga'] * $item['jumlah'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uang = (int)$_POST['uang'];
    if ($uang >= $total_harga) {
        $kembalian = $uang - $total_harga;
        echo "<p>Pembayaran berhasil! Kembalian Anda: Rp. " . number_format($kembalian, 0, ',', '.') . "</p>";
        // Kosongkan keranjang
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $user_id]);
        header("Location: home.php");
        exit();
    } else {
        $error = "Uang Anda kurang! Total yang harus dibayar: Rp. " . number_format($total_harga, 0, ',', '.');
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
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
        <h3>Checkout</h3>
        <p>Total Harga: Rp. <?= number_format($total_harga, 0, ',', '.') ?></p>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label for="uang" class="form-label">Masukkan Jumlah Uang:</label>
                <input type="number" class="form-control" id="uang" name="uang" required>
            </div>
            <button type="submit" class="btn btn-success">Bayar</button>
        </form>
    </main>
</body>
</html>