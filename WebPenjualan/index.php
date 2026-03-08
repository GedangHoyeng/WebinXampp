<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Motivasi Anda</title>
    
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Stylesheet -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="main-header">
        <div class="container">
            <a href="#home" class="logo">BookMotive</a>
            <nav class="main-nav">
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#toko">Toko</a></li>
                    <li><a href="#kontak">Kontak</a></li>
                    <li>
                        <a href="cart.php" class="cart-link">
                            Keranjang
                            <?php 
                            if (!empty($_SESSION['cart'])) {
                                echo '<span>' . count($_SESSION['cart']) . '</span>';
                            }
                            ?>
                        </a>
                    </li>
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
        <!-- ====== Home Section ====== -->
        <section id="home" class="hero-section">
            <div class="container hero-content">
                <div class="hero-text">
                    <h1>Ubah Hidup Anda, Satu Halaman Sekaligus.</h1>
                    <?php
                    if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
                        echo '<p>Selamat datang kembali, ' . htmlspecialchars($_SESSION["email"]) . '!</p>';
                    }
                    ?>
                    <a href="#toko" class="btn btn-primary">Lihat Buku</a>
                </div>
                <div class="hero-image">
                    <img src="assets/GambarJudul.png" alt="Foto buku motivasi">
                </div>
            </div>
        </section>

        <!-- ====== Tentang Section ====== -->
        <section id="tentang">
            <div class="container section-content">
                <h2 class="section-title">Tentang Buku Ini</h2>
                <div class="about-content">
                    <div class="about-description">
                        <p>Ini bukan sekadar buku; ini adalah teman perjalanan Anda menuju versi terbaik dari diri Anda. Ditulis dengan bahasa yang lugas dan penuh gairah, setiap bab dirancang untuk membuka potensi tersembunyi Anda.</p>
                        <h3>Manfaat yang Anda Dapatkan:</h3>
                        <ul>
                            <li>Membangun kepercayaan diri yang tak tergoyahkan.</li>
                            <li>Mengubah pola pikir negatif menjadi positif.</li>
                            <li>Menemukan tujuan hidup yang jelas.</li>
                            <li>Strategi praktis untuk mengatasi rintangan.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- ====== Penulis Section ====== -->
        <section id="penulis" class="author-section">
            <div class="container section-content">
                <h2 class="section-title">Profil Penulis</h2>
                <div class="author-content">
                    <div class="author-image">
                        <img src="assets/profilpenulis.jpg" alt="Foto profil penulis">
                    </div>
                    <div class="author-bio">
                        <h3>Amelia-chan</h3>
                        <p>Seorang penulis dan pembicara motivasi dengan pengalaman lebih dari 10 tahun dalam pengembangan diri. Amelia telah membantu ribuan orang menemukan jalan mereka dan mencapai impian yang sebelumnya mereka anggap mustahil.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ====== Toko Section ====== -->
        <section id="toko">
            <div class="container section-content">
                <h2 class="section-title">Dapatkan Buku Anda Sekarang!</h2>
                <?php if(isset($_GET['status']) && $_GET['status'] == 'added'): ?>
                    <div class="form-success-message" style="margin-bottom: 30px;">
                        Produk berhasil ditambahkan ke keranjang!
                    </div>
                <?php endif; ?>
                <div class="product-grid">
                    <!-- Product Card 1 -->
                    <div class="product-card">
                        <img src="assets/SampulPertama.png" alt="Sampul Buku Warga Negara Bijak">
                        <h3>Warga Negara Bijak</h3>
                        <p class="price">Rp 5000</p>
                        <p>Edisi digital (PDF) yang bisa langsung Anda download setelah pembayaran.</p>
                        <form action="cart_handler.php" method="POST">
                            <input type="hidden" name="product_id" value="1">
                            <input type="hidden" name="product_name" value="Warga Negara Bijak">
                            <input type="hidden" name="product_price" value="5000">
                            <input type="hidden" name="product_image" value="book-1.png">
                            <button type="submit" class="btn btn-primary">Dapatkan Ebook</button>
                        </form>
                    </div>
                    <!-- Product Card 2 -->
                    <div class="product-card">
                        <img src="assets/Membangun Jiwa Juang Tinggi.png" alt="Sampul Buku Motivasi 2">
                        <h3>Membangun Jiwa Juang Tinggi</h3>
                        <p class="price">Rp 15000</p>
                        <p>Edisi digital (PDF) yang dilengkapi dengan workbook praktis.</p>
                        <form action="cart_handler.php" method="POST">
                            <input type="hidden" name="product_id" value="2">
                            <input type="hidden" name="product_name" value="Membangun Jiwa Juang Tinggi">
                            <input type="hidden" name="product_price" value="15000">
                            <button type="submit" class="btn btn-primary">Dapatkan Ebook</button>
                        </form>
                    </div>
                    <!-- Product Card 3 -->
                    <div class="product-card">
                        <img src="assets/Bahagia Hidup Sederhana.png" alt="Sampul Buku Motivasi 3">
                        <h3>Bahagia Hidup Sederhana</h3>
                        <p class="price">Rp 50000</p>
                        <p>Edisi digital (PDF) plus bonus audio summary untuk Anda dengarkan.</p>
                        <form action="cart_handler.php" method="POST">
                            <input type="hidden" name="product_id" value="3">
                            <input type="hidden" name="product_name" value="Bahagia Hidup Sederhana">
                            <input type="hidden" name="product_price" value="50000">
                            <button type="submit" class="btn btn-primary">Dapatkan Ebook</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- ====== Testimoni Section ====== -->
        <section id="testimoni" class="testimonial-section">
            <div class="container section-content">
                <h2 class="section-title">Apa Kata Mereka?</h2>
                <div class="testimonial-grid">
                    <div class="testimonial-card">
                        <img src="assets/testi-1.png" alt="Foto testimoni 1" class="testimonial-avatar">
                        <p>"Buku ini benar-benar mengubah cara saya memandang hidup. Sangat direkomendasikan!"</p>
                        <h4>- Agus Ariawan</h4>
                    </div>
                    <div class="testimonial-card">
                        <img src="assets/testi-2.png" alt="Foto testimoni 2" class="testimonial-avatar">
                        <p>"Praktis dan langsung ke intinya. Saya berhasil menerapkan strateginya dalam pekerjaan saya."</p>
                        <h4>- Budi Santoso</h4>
                    </div>
                    <div class="testimonial-card">
                        <img src="assets/testi-3.png" alt="Foto testimoni 3" class="testimonial-avatar">
                        <p>"Awalnya ragu, tapi setelah membaca, saya merasa seperti terlahir kembali. Terima kasih!"</p>
                        <h4>- Maria Garcia</h4>
                    </div>
                </div>
            </div>
        </section>

        <!-- ====== Kontak Section ====== -->
        <section id="kontak">
            <div class="container section-content">
                <h2 class="section-title">Hubungi Kami</h2>
                <div class="contact-content">
                    <div class="contact-info">
                        <h3>Punya Pertanyaan?</h3>
                        <p>Kami siap membantu Anda. Hubungi kami melalui salah satu cara di bawah ini.</p>
                        <p><strong>Email:</strong> info@bookmotive.com</p>
                        <p><strong>WhatsApp:</strong> <a href="https://wa.me/6285723052692" target="_blank">+62 857 2305 2692</a></p>
                    </div>
                    <div class="contact-form">
                        <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                            <div class="form-success-message">
                                Terima kasih! Pesan Anda telah berhasil dikirim.
                            </div>
                        <?php elseif(isset($_GET['status']) && $_GET['status'] == 'error'): ?>
                            <div class="form-error-message">
                                Terjadi kesalahan. Silakan coba lagi.
                            </div>
                        <?php endif; ?>
                        <form action="contact_handler.php" method="POST">
                            <input type="text" name="name" placeholder="Nama Anda" required>
                            <input type="email" name="email" placeholder="Email Anda" required>
                            <textarea name="message" rows="5" placeholder="Pesan Anda" required></textarea>
                            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="main-footer">
        <div class="container">
            <p>&copy; 2025 BookMotive. Semua Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="script.js"></script>
</body>
</html>
