<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang GoGo Bakery</title>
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
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h2 class="text-center mb-4">Tentang GoGo Bakery</h2>
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Selamat Datang di GoGo Bakery!</h5>
                        <p class="card-text">
                            GoGo Bakery adalah toko roti modern yang didirikan pada tahun 2022. 
                            Kami menghadirkan berbagai pilihan roti dan kue dengan kualitas terbaik 
                            menggunakan bahan-bahan premium pilihan.
                        </p>
                        <p class="card-text">
                            Visi kami adalah menjadi toko roti terpercaya yang menghadirkan 
                            kelezatan dalam setiap gigitan. Setiap produk kami dibuat dengan 
                            penuh cinta dan dedikasi oleh para baker profesional.
                        </p>
                        <p class="card-text">
                            Jam Operasional:<br>
                            Senin - Sabtu: 08.00 - 21.00 WIB
                        </p>
                        <p class="card-text">
                            Alamat:<br>
                            Perum Pepabri 03/07 Tingkir<br>
                            Salatiga<br>
                            Telp: (022) 587-192
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
