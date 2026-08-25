<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - My Kisah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="tooplate-winter-gallery.css?v=<?= time(); ?>">
    <style>
        body {
            background-color: #ffffff !important;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            background: #ffffff;
        }
        .form-group { margin-bottom: 1rem; }
        .submit-btn {
            background: #5b8eab;
            color: #ffffff;
            border: none;
            padding: 0.75rem;
            width: 100%;
            border-radius: 10px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2 class="text-center mb-4">Login</h2>
        <form action="proses_karakter.php" method="POST">
            <div class="form-group">
                <label>Username :</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password :</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="submit-btn mt-3">Masuk</button>
        </form>

        <div class="mt-3 text-center small">
            <p class="mb-1">Belum punya akun? <a href="register.php">Daftar sekarang!</a></p>
            <p><a href="https://wa.me/62895385319237?text=Halo%20Admin,%20saya%20lupa%20password%20akun%20galeri" target="_blank">Lupa password? Hubungi admin</a></p>
        </div>
        
        <?php if(isset($_GET['error']) || isset($_GET['salah'])): ?>
            <div class="alert alert-danger mt-3 text-center small">
                Login Gagal
            </div>
        <?php endif; ?>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>