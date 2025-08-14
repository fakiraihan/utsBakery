<?php
session_start();
include 'functions.php';

// Redirect jika pengguna belum login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil data produk dari database
$produk = getAllProducts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-image {
            width: 100%; /* Gambar akan memenuhi lebar kartu */
            height: 200px; /* Tinggi tetap 200px */
            object-fit: cover; /* Memastikan gambar tetap proporsional */
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        /* Fade-In */
        .fade-in {
            opacity: 0;
            transition: opacity 1s ease-in;
        }

        .fade-in.visible {
            opacity: 1;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="home.php">GoGo Bakery</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang</a></li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="edit.php">Edit Produk</a></li>
                    <?php endif; ?>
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
            <?php foreach ($produk as $item): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 fade-in">
                        <!-- Gambar produk -->
                        <img src="images/<?= $item['gambar'] ?>" class="product-image" alt="<?= $item['nama'] ?>">
                        <div class="card-body d-flex flex-column">
                            <!-- Nama produk -->
                            <h5 class="card-title"><?= $item['nama'] ?></h5>
                            <!-- Harga produk -->
                            <p class="card-text text-success fw-bold">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                            <!-- Tombol Detail dan Tambah -->
                            <div class="mt-auto">
                                <a href="detail.php?produk=<?= $item['id'] ?>" class="btn btn-primary w-100 mb-2">Detail</a>
                                <a href="cart.php?produk=<?= $item['id'] ?>&action=add" class="btn btn-success w-100">Tambah</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    
        <!-- JS -->
        <script>
        document.addEventListener("DOMContentLoaded", function() {
            const cards = document.querySelectorAll('.fade-in');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('visible');
                }, index * 100);
            });
        });
        </script>

    </main>

</body>
</html>