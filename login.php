<?php
session_start();
require 'functions.php';

if (isset($_POST['login'])) {
    // Sanitasi input
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);

    // Query untuk mendapatkan data pengguna berdasarkan username
    $query = "SELECT * FROM bosses WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Verifikasi password
        if (password_verify($password, $row['password'])) {
            // Simpan informasi login ke session
            $_SESSION['login'] = true;
            $_SESSION['role'] = $row['role'];
            $_SESSION['username'] = $row['username'];

            // Redirect berdasarkan peran
            if ($row['role'] === 'admin') {
                header("Location: index.php");
            } elseif ($row['role'] === 'kasir') {
                header("Location: form.php");
            } else {
                $_SESSION['login_gagal'] = "Role tidak valid!";
                header("Location: login.php");
            }
            exit;
        } else {
            $_SESSION['login_gagal'] = "Password salah!";
        }
    } else {
        $_SESSION['login_gagal'] = "Username tidak ditemukan!";
    }

    // Redirect kembali ke halaman login jika gagal
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin BOSS COFFEE</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom styles -->
    <style>
        html, body {
            height: 100%;
        }
        
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
        }
        
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 15px;
        }
        
        .login-card {
            background-color: #fff;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            padding: 2rem;
        }
        
        .login-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem auto;
        }
        
        .btn-login {
            background-color: #6c3d1f;
            border-color: #6c3d1f;
            color: white;
            font-weight: 500;
            padding: 0.5rem 0;
            width: 100%;
        }
        
        .btn-login:hover {
            background-color: #5a331a;
            border-color: #5a331a;
            color: white;
        }
        
        .title-text {
            color: #6c3d1f;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="text-center mb-4">
                <!-- You can add a logo here -->
                <!-- <img src="logo.png" alt="BOSS COFFEE Logo" class="login-logo"> -->
                <h3 class="fw-bold title-text">KEMAL FREIS</h3>
                <p class="text-muted">PLEASE LOGIN FIRST</p>
            </div>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                </div>
                
                <div class="mb-4">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                </div>
                
                <?php 
                if (isset($_SESSION['login_gagal'])) {
                    echo '<div class="alert alert-danger text-center" role="alert">' . $_SESSION['login_gagal'] . '</div>';
                    unset($_SESSION['login_gagal']); // Hapus pesan setelah ditampilkan
                }
                ?>
                
                <div class="d-grid mb-3">
                    <button type="submit" name="login" class="btn btn-login">LOGIN</button>
                </div>
                
                <p class="text-center mb-0">
                    <a href="signup.php" class="text-decoration-none">Do you have an account?</a>
                </p>
            </form>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>