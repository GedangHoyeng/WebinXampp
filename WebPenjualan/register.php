<?php
session_start();

// Jika pengguna sudah login, redirect ke halaman utama
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - BookMotive</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page-body">

    <div class="login-container">
        <div class="login-box">
            <a href="index.php" class="logo" style="text-align: center; display: block; margin-bottom: 20px;">BookMotive</a>
            <h2>Buat Akun Baru</h2>

            <?php 
            if(isset($_GET['error'])){
                if ($_GET['error'] == 'password') {
                    echo '<p class="login-error">Password tidak cocok. Silakan coba lagi.</p>';
                } elseif ($_GET['error'] == 'email') {
                    echo '<p class="login-error">Email sudah terdaftar. Silakan gunakan email lain.</p>';
                } elseif ($_GET['error'] == 'invalid_email') {
                    echo '<p class="login-error">Format email tidak valid.</p>';
                }
            }
            ?>

            <form action="register_handler.php" method="POST">
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="input-group">
                    <label for="confirm_password">Konfirmasi Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar</button>
            </form>
            <div class="login-footer">
                <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
            </div>
        </div>
    </div>

</body>
</html>
