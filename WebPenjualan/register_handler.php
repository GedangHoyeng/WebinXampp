<?php
// Memasukkan file koneksi database
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // 1. Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.php?error=invalid_email");
        exit;
    }

    // 2. Cek apakah password cocok
    if ($password !== $confirm_password) {
        header("Location: register.php?error=password");
        exit;
    }

    // 3. Cek apakah email sudah ada di DATABASE
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->fetch()) {
        header("Location: register.php?error=email");
        exit;
    }

    // 4. Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // 5. Simpan pengguna baru ke DATABASE
    $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (:email, :password)");
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password_hash);
    
    if ($stmt->execute()) {
        // 6. Redirect ke halaman login dengan pesan sukses
        header("Location: login.php?status=registered");
    } else {
        // Jika ada error saat menyimpan
        header("Location: register.php?error=dberror");
    }
    exit;

} else {
    // Jika file diakses langsung, redirect ke halaman utama
    header("Location: index.php");
    exit;
}
?>
