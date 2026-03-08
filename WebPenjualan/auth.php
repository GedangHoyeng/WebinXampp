<?php
session_start();
require_once 'database.php';

// Cek apakah form telah di-submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Cari pengguna di database
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Jika berhasil, set session variables
        $_SESSION['loggedin'] = true;
        $_SESSION['email'] = $email;

        // Redirect ke halaman utama
        header("location: index.php");
        exit;
    } else {
        // Jika gagal, redirect kembali ke halaman login dengan pesan error
        header("location: login.php?error=1");
        exit;
    }
} else {
    // Jika file diakses langsung, redirect ke halaman login
    header("location: login.php");
    exit;
}
?>
