<?php
$host = 'localhost';
$dbname = 'bakery';
$username = 'root'; 
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function loginUser($username, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

function registerUser($username, $password) {
    global $pdo;
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
    return $stmt->execute(['username' => $username, 'password' => $hashed_password]);
}

function getAllProducts() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM products");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function addProduct($nama, $harga, $deskripsi, $gambar) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO products (nama, harga, deskripsi, gambar) VALUES (:nama, :harga, :deskripsi, :gambar)");
    return $stmt->execute([
        'nama' => $nama,
        'harga' => $harga,
        'deskripsi' => $deskripsi,
        'gambar' => $gambar
    ]);
}

function updateProduct($id, $nama, $harga, $deskripsi, $gambar) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE products SET nama = :nama, harga = :harga, deskripsi = :deskripsi, gambar = :gambar WHERE id = :id");
    return $stmt->execute([
        'id' => $id,
        'nama' => $nama,
        'harga' => $harga,
        'deskripsi' => $deskripsi,
        'gambar' => $gambar
    ]);
}

function deleteProduct($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
    return $stmt->execute(['id' => $id]);
}

function addToCart($user_id, $product_id, $jumlah) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, jumlah) VALUES (:user_id, :product_id, :jumlah)");
    return $stmt->execute([
        'user_id' => $user_id,
        'product_id' => $product_id,
        'jumlah' => $jumlah
    ]);
}

function getCartByUserId($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT c.id, p.nama, p.harga, c.jumlah FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = :user_id");
    $stmt->execute(['user_id' => $user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function removeFromCart($cart_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = :id");
    return $stmt->execute(['id' => $cart_id]);
}

