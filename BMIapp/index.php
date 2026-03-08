<?php
$page_title = "BMIapp - Kalkulator Kesehatan dan Gaya Hidup";
include 'includes/header.php';
?>

<div class="container">
    <section class="hero">
        <h1>Selamat Datang di BMIapp</h1>
        <p>Platform kesehatan lengkap untuk menghitung BMI, mendapatkan edukasi, dan tips gaya hidup sehat</p>
        <a href="bmi-calculator.php" class="btn">Hitung BMI Sekarang</a>
    </section>

    <section class="features">
        <div class="feature-card">
            <i>⚖️</i>
            <h3>Kalkulator BMI</h3>
            <p>Hitung Indeks Massa Tubuh Anda dengan mudah dan dapatkan analisis kesehatan yang akurat</p>
        </div>
        <div class="feature-card">
            <i>📚</i>
            <h3>Edukasi Kesehatan</h3>
            <p>Akses artikel dan informasi terpercaya tentang kesehatan, nutrisi, dan kebugaran</p>
        </div>
        <div class="feature-card">
            <i>💡</i>
            <h3>Tips Gaya Hidup</h3>
            <p>Dapatkan saran praktis untuk menerapkan gaya hidup sehat dalam keseharian Anda</p>
        </div>
    </section>

    <section class="latest-articles">
        <h2 style="text-align: center; margin-bottom: 2rem;">Artikel Terbaru</h2>
        <div class="articles-grid">
            <?php
            include 'includes/db_config.php';
            $stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC LIMIT 3");
            $articles = $stmt->fetchAll();
            
            foreach($articles as $article): ?>
            <div class="article-card">
                <div class="article-image">
                    <?php echo substr($article['title'], 0, 1); ?>
                </div>
                <div class="article-content">
                    <h3><?php echo $article['title']; ?></h3>
                    <p><?php echo substr($article['content'], 0, 150) . '...'; ?></p>
                    <a href="education.php#article-<?php echo $article['id']; ?>" class="btn" style="margin-top: 1rem;">Baca Selengkapnya</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>