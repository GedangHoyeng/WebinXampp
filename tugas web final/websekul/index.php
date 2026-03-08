<?php
// File: index.php (versi dengan database)
require_once 'config/functions.php';

// Set variabel default
$school_settings = [];
$latest_news = [];
$db_error = false;

try {
    // Ambil data dari database
    $school_settings = getSchoolSettings();
    $latest_news = getLatestNews(3);
} catch (PDOException $e) {
    // Tangani error jika database/tabel tidak ditemukan
    $db_error = true;
    // Atur data fallback agar halaman tidak rusak
    $school_settings = [
        'school_name' => 'SMK Negeri 1 Coding',
        'established_year' => 1985
    ];
}


// Set variabel untuk komponen
$page_title = "Beranda";
$site_title = $school_settings['school_name'] ?? "SMK Negeri 1 Coding";

// Include header
include 'components/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h2>Selamat Datang di <?php echo $site_title; ?></h2>
            <p>Membentuk generasi cerdas dan berkarakter sejak <?php echo $school_settings['established_year'] ?? ''; ?></p>
            <a href="about.php" class="btn-primary">Pelajari Lebih Lanjut</a>
        </div>
    </section>

    <!-- Berita Terbaru -->
    <section class="news-section">
        <div class="container">
            <h2>Berita Terbaru</h2>

            <?php if ($db_error): ?>
                <div class="error-message">
                    <p><strong>Koneksi Database Gagal.</strong></p>
                    <p>Pastikan database `sekolah_db` sudah dibuat dan tabel `settings` serta `news` sudah di-import. Lihat file `webtutor.html` untuk struktur SQL.</p>
                </div>
            <?php elseif (!empty($latest_news)): ?>
                <div class="news-grid">
                    <?php foreach($latest_news as $news): ?>
                    <div class="news-card">
                        <h3><?php echo htmlspecialchars($news['title']); ?></h3>
                        <p class="date"><?php echo formatTanggal($news['created_at']); ?></p>
                        <p><?php echo substr(strip_tags($news['content']), 0, 150) . '...'; ?></p>
                        <a href="news-detail.php?id=<?php echo $news['id']; ?>" class="read-more">
                            Baca Selengkapnya
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Belum ada berita terbaru.</p>
            <?php endif; ?>

        </div>
    </section>

    <!-- Pendaftaran Online Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Pendaftaran Siswa Baru Telah Dibuka!</h2>
            <p>Daftarkan putra-putri Anda secara online melalui portal pendaftaran kami. Prosesnya cepat dan mudah.</p>
            <a href="../pendaftaran-siswa/" class="btn-cta">Daftar Sekarang</a>
        </div>
    </section>
</main>

<?php include 'components/footer.php'; ?>