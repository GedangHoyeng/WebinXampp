<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - BookMotive</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="main-header">
        <div class="container">
            <a href="index.php#home" class="logo">BookMotive</a>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php#home">Home</a></li>
                    <li><a href="index.php#toko">Toko</a></li>
                    <li><a href="cart.php">Keranjang</a></li>
                    <?php
                    if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
                        echo '<li><a href="logout.php" class="btn-nav">Logout</a></li>';
                    } else {
                        echo '<li><a href="login.php" class="btn-nav">Login</a></li>';
                    }
                    ?>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section id="cart-page">
            <div class="container">
                <h2 class="section-title">Keranjang Belanja Anda</h2>
                
                <?php if (!empty($_SESSION['cart'])): ?>
                    <div class="cart-items">
                        <table>
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total = 0;
                                foreach ($_SESSION['cart'] as $key => $item) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($item['name']) . "</td>";
                                    echo "<td>Rp " . number_format($item['price'], 0, ',', '.') . "</td>";
                                    echo "<td>";
                                    echo "<form action='cart_handler.php' method='post' style='display:inline;'>";
                                    echo "<input type='hidden' name='action' value='delete'>";
                                    echo "<input type='hidden' name='item_key' value='" . $key . "'>";
                                    echo "<button type='submit' class='btn-delete'>Hapus</button>";
                                    echo "</form>";
                                    echo "</td>";
                                    echo "</tr>";
                                    $total += $item['price'];
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="cart-summary">
                        <?php
                        $total = 0;
                        $message_items = "";
                        foreach ($_SESSION['cart'] as $item) {
                            $total += $item['price'];
                            $message_items .= "- " . htmlspecialchars($item['name']) . " (Rp " . number_format($item['price'], 0, ',', '.') . ")\n";
                        }

                        $whatsapp_number = "6285723052692";
                        $message = "Halo, saya ingin memesan buku berikut:\n\n" . $message_items . "\nTotal: Rp " . number_format($total, 0, ',', '.') . "";
                        $whatsapp_url = "https://wa.me/" . $whatsapp_number . "?text=" . urlencode($message);
                        ?>
                        <h3>Total Belanja: <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span></h3>
                        <a href="<?php echo $whatsapp_url; ?>" target="_blank" class="btn btn-primary">Lanjutkan ke Checkout (via WhatsApp)</a>
                    </div>

                <?php else: ?>
                    <div class="cart-empty">
                        <p>Keranjang belanja Anda masih kosong.</p>
                        <a href="index.php#toko" class="btn btn-primary">Mulai Belanja</a>
                    </div>
                <?php endif; ?>

            </div>
        </section>
    </main>

    <footer class="main-footer">
        <div class="container">
            <p>&copy; 2025 BookMotive. Semua Hak Cipta Dilindungi.</p>
        </div>
    </footer>

</body>
</html>
