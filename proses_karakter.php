<?php
session_start();
include "koneksi.php";

// ===== TAMBAH FOTO (LIST) =====
if(isset($_POST['addList'])){
    $namakarakter = mysqli_real_escape_string($con, $_POST['namakarakter']);
    $komentar = mysqli_real_escape_string($con, $_POST['komentar']);
    $id_user = $_SESSION['id_user'];
    $redirect = isset($_POST['redirect_to']) ? $_POST['redirect_to'] : 'index.php';

    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $tempname = $_FILES['image']['tmp_name'];
        $folder = 'Images/' . $file_name;

        if(move_uploaded_file($tempname, $folder)){
            $query = mysqli_query($con, "INSERT INTO karakter (id_user, gambar_cover, nama, komentar) VALUES ('$id_user', '$file_name', '$namakarakter', '$komentar')");
            if($query) {
                header("Location: " . $redirect);
                exit();
            } else {
                echo "Gagal menyimpan data ke database: " . mysqli_error($con);
            }
        } else {
            echo "File gagal diupload";
        }
    } else {
        echo "Silakan pilih file gambar yang valid";
    }
}

// ===== HAPUS FOTO (LIST) =====
if(isset($_POST['hapusList'])){
    $id = mysqli_real_escape_string($con, $_POST['id']);
    $id_user = $_SESSION['id_user'];
    $redirect = isset($_POST['redirect_to']) ? $_POST['redirect_to'] : 'dashboard.php';

    // 1. Ambil data dari database
    $query = mysqli_query($con, "SELECT * FROM karakter WHERE id = '$id' AND id_user = '$id_user'");
    if(mysqli_num_rows($query) > 0){
        $row = mysqli_fetch_assoc($query);

        // 2. Hapus file gambar
        $imageFile = 'Images/' . $row['gambar_cover'];
        if(file_exists($imageFile) && !empty($row['gambar_cover'])){
            unlink($imageFile);
        }

        // 3. Hapus data dari database
        $delQuery = mysqli_query($con, "DELETE FROM karakter WHERE id = '$id' AND id_user = '$id_user'");
        if($delQuery){
            header("Location: " . $redirect);
            exit();
        } else {
            echo "Gagal menghapus data: " . mysqli_error($con);
        }
    } else {
        echo "Data tidak ditemukan.";
    }
}

// ===== EDIT FOTO (LIST) =====
if(isset($_POST['editList'])) {
    $id = mysqli_real_escape_string($con, $_POST['id']);
    $nama = mysqli_real_escape_string($con, $_POST['nama']);
    $komentar = mysqli_real_escape_string($con, $_POST['komentar']);
    $id_user = $_SESSION['id_user'];
    $redirect = isset($_POST['redirect_to']) ? $_POST['redirect_to'] : 'dashboard.php';

    $query = "UPDATE karakter SET nama = '$nama', komentar = '$komentar' WHERE id = '$id' AND id_user = '$id_user'";
    $result = mysqli_query($con, $query);

    if($result){
        header("Location: " . $redirect);
        exit();
    } else {
        echo "Gagal update data: " . mysqli_error($con);
    }
}

// ===== TOGGLE FAVORITE =====
if(isset($_POST['toggleFavorite'])) {
    $id = mysqli_real_escape_string($con, $_POST['id']);
    $id_user = $_SESSION['id_user'];
    $redirect = isset($_POST['redirect_to']) ? $_POST['redirect_to'] : 'dashboard.php';

    // Toggle status
    $query = "UPDATE karakter SET is_favorite = NOT is_favorite WHERE id = '$id' AND id_user = '$id_user'";
    $result = mysqli_query($con, $query);

    if($result){
        header("Location: " . $redirect);
        exit();
    } else {
        echo "Gagal mengubah status favorit: " . mysqli_error($con);
    }
}

// ===== UBAH USERNAME & PASSWORD AKUN =====
if(isset($_POST['ubahAkun'])) {
    $id_user = $_SESSION['id_user'];
    $username_baru = trim($_POST['username']);
    $password_baru = trim($_POST['password']);
    $redirect = isset($_POST['redirect_to']) ? $_POST['redirect_to'] : 'index.php';

    if(empty($username_baru)){
        echo "<script>alert('Username tidak boleh kosong');window.history.back();</script>";
        exit;
    }

    $username_clean = mysqli_real_escape_string($con, $username_baru);

    // Cek apakah username sudah dipakai oleh akun lain
    $cekUser = mysqli_query($con, "SELECT id_user FROM akun WHERE username = '$username_clean' AND id_user != '$id_user'");
    if(mysqli_num_rows($cekUser) > 0){
        echo "<script>alert('Username sudah digunakan oleh akun lain. Silakan pilih username berbeda.');window.history.back();</script>";
        exit;
    }

    if(!empty($password_baru)){
        // Jika password diisi, update password baru yang di-hash
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $query = "UPDATE akun SET username = '$username_clean', pw = '$password_hash' WHERE id_user = '$id_user'";
    } else {
        // Jika password kosong, hanya update username
        $query = "UPDATE akun SET username = '$username_clean' WHERE id_user = '$id_user'";
    }

    $result = mysqli_query($con, $query);

    if($result){
        $_SESSION['username'] = $username_baru;
        header("Location: " . $redirect . (strpos($redirect, '?') !== false ? '&' : '?') . "status=akun_updated");
        exit();
    } else {
        echo "Gagal memperbarui akun: " . mysqli_error($con);
    }
}

// ===== LOGIN =====
if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        echo "<script>alert('Username dan password wajib diisi');window.history.back();</script>";
        exit;
    }

    $username_clean = mysqli_real_escape_string($con, $username);
    $query = mysqli_query($con, "SELECT * FROM akun WHERE username='$username_clean'");

    if(mysqli_num_rows($query) == 1){
        $data = mysqli_fetch_assoc($query);

        if(password_verify($password, $data['pw'])){
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['username'] = $data['username'];

            header("Location: index.php");
            exit;
        } else {
            header("Location: login.php?error=password");
            exit;
        }
    } else {
        header("Location: login.php?salah=password");
        exit;
    }
}

// ===== REGISTER =====
if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $password_konfirmasi = trim($_POST['password_konfirmasi']);

    if(empty($username) || empty($password) || empty($password_konfirmasi)){
        header("Location: register.php?error=Semua kolom wajib diisi");
        exit;
    }

    if($password !== $password_konfirmasi){
        header("Location: register.php?error=Password tidak cocok");
        exit;
    }

    $username_clean = mysqli_real_escape_string($con, $username);
    
    // Cek apakah username sudah ada
    $cekUser = mysqli_query($con, "SELECT id_user FROM akun WHERE username = '$username_clean'");
    if(mysqli_num_rows($cekUser) > 0){
        header("Location: register.php?error=Username sudah digunakan");
        exit;
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $query = mysqli_query($con, "INSERT INTO akun (username, pw) VALUES ('$username_clean', '$password_hash')");

    if($query){
        // Login otomatis
        $id_user = mysqli_insert_id($con);
        $_SESSION['id_user'] = $id_user;
        $_SESSION['username'] = $username;

        header("Location: index.php");
        exit;
    } else {
        header("Location: register.php?error=Gagal mendaftar");
        exit;
    }
}
?>
    