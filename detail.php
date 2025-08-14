<?php
session_start();
include 'functions.php';

if (!isset($_GET['produk'])) {
    header("Location: home.php");
    exit();
}

$produk_id = $_GET['produk'];
$produk = getProductById($produk_id);

if (!$produk) {
    header("Location: home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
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
        <div class="row">
            <div class="col-md-6">
                <img src="images/<?= $produk['gambar'] ?>" class="img-fluid" alt="<?= $produk['nama'] ?>">
            </div>
            <div class="col-md-6">
                <h2><?= $produk['nama'] ?></h2>
                <p class="text-muted"><?= $produk['deskripsi'] ?></p>
                <p class="h4 text-success"><?= number_format($produk['harga'], 0, ',', '.') ?></p>
                <form method="GET" action="cart.php">
                    <input type="hidden" name="produk" value="<?= $produk['id'] ?>">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah:</label>
                        <input type="number" class="form-control" id="jumlah" name="jumlah" value="1" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-success">Tambah ke Keranjang</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>