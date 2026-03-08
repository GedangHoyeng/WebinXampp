<?php
// File: news-detail.php
require_once 'config/functions.php';

// Ambil ID berita dari URL, pastikan itu adalah angka
$news_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Jika ID tidak valid, alihkan ke halaman berita
if ($news_id <= 0) {
    header('Location: news.php');
    exit;
}

// Ambil detail berita dari database
$news = getNewsById($news_id);
$school_settings = getSchoolSettings();

// Jika berita dengan ID tersebut tidak ditemukan, alihkan ke halaman berita
if (!$news) {
    header('Location: news.php');
    exit;
}

// Set variabel untuk komponen
$page_title = $news['title'];
$site_title = $school_settings['school_name'] ?? "SMK Negeri 1 Coding";

// Include header
include 'components/header.php';
?>

<main class="main-content">
    <div class="container">
        <article class="news-full-article">
            <header class="article-header">
                <h1><?php echo htmlspecialchars($news['title']); ?></h1>
                <div class="article-meta">
                    <span class="author">👤 Oleh: <?php echo htmlspecialchars($news['author']); ?></span>
                    <span class="date">📅 Terbit pada: <?php echo formatTanggal($news['created_at']); ?></span>
                </div>
            </header>

            <div class="article-content">
                <?php echo nl2br(htmlspecialchars($news['content'])); ?>
            </div>

            <div class="back-to-news">
                <a href="news.php">⬅️ Kembali ke Daftar Berita</a>
            </div>
        </article>
    </div>
</main>

<?php include 'components/footer.php'; ?>
