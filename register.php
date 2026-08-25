<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - My Kisah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="tooplate-winter-gallery.css?v=<?= time(); ?>">
    <style>
        *, *::before, *::after,
        a, a *, a:hover, a:hover *, a:focus, a:focus *, a:active, a:active *, a:visited, a:visited *,
        .logo, .user-dropdown-btn, .user-dropdown-item, .btn {
            text-decoration: none !important;
        }
    </style>
</head>
<body>
    <section class="hero" id="home">

        <!-- KIRI : BACKGROUND -->
        <div class="hero-left">
            <div class="hero-bg"></div>
            <div class="hero-bg"></div>
            <div class="hero-bg"></div>

            <div class="hero-content">
                <h1>Birth Day Gift for<br> Naura and Clara</h1>
                <p>Made by Robi</p>
            </div>
        </div>

        <!-- KANAN : PANEL FORM -->
        <div class="hero-right center">
            <div class="contact-section">
                <div class="card">
                    <div class="card-header">
                        <h1>Daftar Akun</h1>
                        <form class="contact-form" action="proses_karakter.php" method="POST">
                            <div class="form-group">
                                <label>Username :</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
        
                            <div class="form-group">
                                <label>Password :</label>
                                <input type="password" name="password"  class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Konfirmasi Password :</label>
                                <input type="password" name="password_konfirmasi"  class="form-control" required>
                            </div>
                            <button type="submit" name="register" class="submit-btn">Daftar</button>
                        </form>  
                        
                        <div class="mt-3 text-center"><br>
                            <h6>Sudah punya akun? <a href="login.php">Login sekarang!</a></h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger">
                                <h4><?= htmlspecialchars($_GET['error']); ?></h4>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </section>


<script src="tooplate-winter-scripts.js"></script>
</body>
</html>
