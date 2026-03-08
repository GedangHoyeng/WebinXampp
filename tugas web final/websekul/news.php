<?php
// File: news.php
require_once 'config/functions.php';

// Ambil data dari database
$all_news = getAllNews();
$school_settings = getSchoolSettings();

// Set variabel untuk komponen
$page_title = "Berita";
$site_title = $school_settings['school_name'] ?? "SMK Negeri 1 Coding";

// Include header
include 'components/header.php';
?>

<main class="main-content">
    <section class="news-section page-section">
        <div class="container">
            <h1 class="page-title">Berita & Pengumuman</h1>
            <p class="page-description">Ikuti berita terbaru dan pengumuman penting dari sekolah kami.</p>

            <?php if (!empty($all_news)): ?>
                <div class="news-list">
                    <?php foreach($all_news as $news): ?>
                    <div class="news-list-item">
                        <div class="news-list-content">
                            <h2 class="news-list-title"><a href="news-detail.php?id=<?php echo $news['id']; ?>"><?php echo htmlspecialchars($news['title']); ?></a></h2>
                            <div class="news-meta">
                                <span class="author">Oleh: <?php echo htmlspecialchars($news['author']); ?></span>
                                <span class="date"> | Tanggal: <?php echo formatTanggal($news['created_at']); ?></span>
                            </div>
                            <p class="news-excerpt"><?php echo substr(strip_tags($news['content']), 0, 250) . '...'; ?></p>
                            <a href="news-detail.php?id=<?php echo $news['id']; ?>" class="read-more">Baca Selengkapnya</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Belum ada berita untuk ditampilkan.</p>
            <?php endif; ?>

        </div>
    </section>
</main>

<?php include 'components/footer.php'; ?>
