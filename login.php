<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Kisah</title>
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
<!--

Tooplate 2151 Winter Gallery

https://www.tooplate.com/view/2151-winter-gallery

Free HTML CSS Template

-->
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
                        <h1>Login</h1>
                        <form class="contact-form" action="proses_karakter.php" method="POST">
                            <div class="form-group">
                                <label>Username :</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
        
                            <div class="form-group">
                                <label>Password :</label>
                                <input type="password" name="password"  class="form-control" required>
                            </div>
                            <button type="submit" name="login" class="submit-btn">Masuk</button>
                        </form>  

                        <div class="mt-3 text-center">
                            <br>
                            <h6>Belum punya akun? <a href="register.php">Daftar sekarang!</a></h6><br>
                            <h6><a href="https://wa.me/62895385319237?text=Woiii%20Admin,%20aku%20lupo%20password%20akun%20galeri%20cak%20mano?">Lupa password? Hubungi admin</a></h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger">
                                <h4>Password Salah</h4>
                            </div>
                        <?php endif; ?>
                        <?php if(isset($_GET['salah'])): ?>
                            <div class="alert alert-danger">
                                <h4>Login Gagal</h4>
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