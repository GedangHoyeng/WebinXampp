<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form dan bersihkan
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = trim($_POST["message"]);

    // Validasi sederhana
    if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($message)) {
        // Jika ada data yang tidak valid, redirect kembali dengan error
        header("Location: index.php?status=error#kontak");
        exit;
    }

    // Format pesan yang akan disimpan
    $timestamp = date("Y-m-d H:i:s");
    $file_content = "Tanggal: {$timestamp}\n";
    $file_content .= "Nama: {$name}\n";
    $file_content .= "Email: {$email}\n";
    $file_content .= "Pesan:\n{$message}\n";
    $file_content .= "--------------------------------------------------\n\n";

    // Tentukan nama file
    $filename = "messages.txt";

    // Simpan pesan ke dalam file
    // Opsi FILE_APPEND akan menambahkan konten baru tanpa menimpa yang lama
    if (file_put_contents($filename, $file_content, FILE_APPEND | LOCK_EX)) {
        // Jika berhasil, redirect dengan status sukses
        header("Location: index.php?status=success#kontak");
        exit;
    } else {
        // Jika gagal menyimpan file, redirect dengan error
        header("Location: index.php?status=error#kontak");
        exit;
    }

} else {
    // Jika file diakses langsung, redirect ke halaman utama
    header("Location: index.php");
    exit;
}
?>
