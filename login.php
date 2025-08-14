<?php
session_start();
include 'functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = loginUser($username, $password);
    if ($user) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_id'] = $user['id']; 
        header("Location: home.php");
        exit();
    } else {
        $error='Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di GoGo Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-image: url('https://img.freepik.com/premium-vector/hand-drawn-seamless-pattern-bakery-elements-bread-pastry-croissant-cake-donut-doodle-sketch-style_253081-150.jpg?semt=ais_hybrid');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-box {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 100%;
            max-width: 400px;
        }
        .login-box h2 {
            font-size: 28px;
            color: #333;
            margin-bottom: 20px;
        }
        .login-box p {
            font-size: 16px;
            color: #555;
            margin-bottom: 20px;
        }
        .btn-login {
            background-color: #f8b400;
            color: #fff;
            border: none;
            padding: 10px 0;
            font-size: 18px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s ease;
        }
        .btn-login:hover {
            background-color: #ff9f43;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Selamat Datang di GoGo Bakery!</h2>
        <p>Login untuk mendapatkan pengalaman terbaik di toko kami.</p>
        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan Username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password" required>
            </div>
            <button type="submit" class="btn btn-login">Login</button>
        </form>
        <p class="mt-3">Belum punya akun? <a href="register.php">Register disini</a></p>
    </div>

     <!-- Script -->
     <script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php if ($error): ?>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: '<?= $error ?>',
                confirmButtonColor: '#d33'
            });
        <?php endif; ?>
    });
    </script>
</body>
</html>