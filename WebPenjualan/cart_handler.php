<?php
session_start();

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Cek jika ada aksi yang dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Aksi untuk menghapus item
    if (isset($_POST['action']) && $_POST['action'] == 'delete') {
        if (isset($_POST['item_key'])) {
            $key_to_delete = $_POST['item_key'];
            if (array_key_exists($key_to_delete, $_SESSION['cart'])) {
                unset($_SESSION['cart'][$key_to_delete]);
            }
        }
        // Redirect kembali ke halaman keranjang
        header("Location: cart.php?status=deleted");
        exit;
    }
    // Aksi untuk menambah item (logika yang sudah ada)
    elseif (isset($_POST['product_id'])) {
        $product_id = $_POST['product_id'];
        $product_name = $_POST['product_name'];
        $product_price = $_POST['product_price'];

        $item = [
            'id' => $product_id,
            'name' => $product_name,
            'price' => $product_price,
            'image' => $_POST['product_image']
        ];

        // Tambahkan item ke session cart
        $_SESSION['cart'][] = $item;

        // Redirect kembali ke halaman toko
        header("Location: index.php?status=added#toko");
        exit;
    }
}

// Jika tidak ada aksi yang valid, redirect ke halaman utama
header("Location: index.php");
exit;
?>
