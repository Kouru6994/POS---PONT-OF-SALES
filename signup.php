<?php
require 'functions.php';

if(isset($_POST["register"])) {
    if (registrasi($_POST) > 0 ) {
        echo "<script>
                alert('Bos baru berhasil ditambahkan');
             </script>";
    } else {
        echo mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HALAMAN REGISTRASI</title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Icon logo -->
    <link rel="icon" href="img/kopi.png">
    
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        
        .registration-form {
            max-width: 400px;
            margin: 40px auto;
            padding: 2rem;
            background-color: rgba(23, 20, 20, 0.8);
            border-radius: 10px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            color: #fff;
        }
        
        .form-label {
            text-align: left;
            width: 100%;
        }
        
        .btn-container {
            margin-top: 1.5rem;
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="registration-form">
            <h2 class="text-center mb-4">Registrasi</h2>
            
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan Username" required>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password" required>
                </div>
                
                <div class="mb-3">
                    <label for="password2" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="password2" name="password2" placeholder="Konfirmasi Password" required>
                </div>
                
                <div class="mb-3">
                    <label for="role" class="form-label">Pilih Role</label>
                    <select class="form-select" name="role" id="role">
                        <option value="kasir">Kasir</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                
                <div class="btn-container">
                    <button type="submit" class="btn btn-primary" name="register">Register</button>
                    <a href="login.php" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Bootstrap 5.3 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>