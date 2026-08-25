<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - My Kisah</title>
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
        .register-card {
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
    <div class="register-card">
        <h2 class="text-center mb-4">Daftar Akun</h2>
        <form action="proses_karakter.php" method="POST">
            <div class="form-group">
                <label>Username :</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password :</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Konfirmasi Password :</label>
                <input type="password" name="password_konfirmasi" class="form-control" required>
            </div>
            <button type="submit" name="register" class="submit-btn mt-3">Daftar</button>
        </form>

        <div class="mt-3 text-center small">
            <p>Sudah punya akun? <a href="login.php">Login sekarang!</a></p>
        </div>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger mt-3 text-center small">
                <?= htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>