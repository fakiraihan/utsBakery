<?php
session_start();
include 'functions.php';

// Pastikan hanya admin yang bisa mengakses halaman ini
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$produk = getAllProducts();
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    
    $upload_dir = 'images/';
    $gambar = '';
    
    if (!empty($_FILES['gambar']['name'])) {
        $file_ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $gambar = uniqid() . '.' . $file_ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $gambar);
    } else if (isset($_POST['existing_gambar'])) {
        $gambar = $_POST['existing_gambar'];
    }

    if (isset($_GET['edit'])) {
        updateProduct($_GET['edit'], $nama, $harga, $deskripsi, $gambar);
    } else {
        addProduct($nama, $harga, $deskripsi, $gambar);
    }
    
    header("Location: home.php");
    exit();
}


if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    if (deleteProduct($id)) {
        $success;
    } else {
        $error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-container {
            max-width: 600px;
            margin: 0 auto;
        }
        .product-list {
            margin-top: 20px;
        }
        .product-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .product-item:last-child {
            border-bottom: none;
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
                </ul>
                <div class="d-flex">
                    <span class="me-3">Selamat Datang, <?= $_SESSION['username'] ?? 'Guest' ?>!</span>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mt-5">
        <h2 class="text-center mb-4">Edit Produk</h2>

        <!-- Form Tambah/Edit Produk -->
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= isset($_GET['edit']) ? $_GET['edit'] : '' ?>">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Produk</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?= isset($_GET['edit']) ? getProductById($_GET['edit'])['nama'] : '' ?>" required>
                </div>
                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" class="form-control" id="harga" name="harga" value="<?= isset($_GET['edit']) ? getProductById($_GET['edit'])['harga'] : '' ?>" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required><?= isset($_GET['edit']) ? getProductById($_GET['edit'])['deskripsi'] : '' ?></textarea>
                </div>
                <div class="mb-3">
                <label for="gambar" class="form-label">Upload Gambar Produk</label>
                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" <?= !isset($_GET['edit']) ? 'required' : '' ?>>
                <?php if(isset($_GET['edit'])): ?>
                    <div class="mt-2">
                        <small class="text-muted">Gambar saat ini: <?= getProductById($_GET['edit'])['gambar'] ?></small>
                        <input type="hidden" name="existing_gambar" value="<?= getProductById($_GET['edit'])['gambar'] ?>">
                    </div>
                <?php endif; ?>
                </div>
                <button type="submit" class="btn btn-primary w-100"><?= isset($_GET['edit']) ? 'Perbarui Produk' : 'Tambah Produk' ?></button>
            </form>
        </div>

        <!-- Daftar Produk -->
        <div class="product-list">
            <h3 class="mt-5">Daftar Produk</h3>
            <?php if (empty($produk)): ?>
                <p>Tidak ada produk tersedia.</p>
            <?php else: ?>
                <?php foreach ($produk as $item): ?>
                    <div class="product-item">
                        <div>
                            <strong><?= $item['nama'] ?></strong> - Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                        </div>
                        <div>
                            <a href="edit.php?edit=<?= $item['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="edit.php?action=delete&id=<?= $item['id'] ?>" class="btn btn-sm btn-danger">Hapus</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if ($error): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '<?= $error ?>',
                    confirmButtonColor: '#d33'
                });
            <?php endif; ?>

            <?php if ($success): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '<?= $success ?>',
                    confirmButtonColor: '#28a745'
                });
            <?php endif; ?>
            
            const deleteButtons = document.querySelectorAll('a[href*="action=delete"]');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const href = this.getAttribute('href');
                    
                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: "Produk akan dihapus permanen!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = href;
                        }
                    });
                });
            });
        });
        </script>

    </main>
</body>
</html>