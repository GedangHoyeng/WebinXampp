<?php
// File: gallery.php
require_once 'config/functions.php';

// Ambil data dari database
$gallery_items = getGalleryByCategory(); // Ambil semua item dari tabel galeri
$school_settings = getSchoolSettings();

// Set variabel untuk komponen
$page_title = "Galeri";
$site_title = $school_settings['school_name'] ?? "SMK Negeri 1 Coding";

// Include header
include 'components/header.php';
?>

<main class="main-content">
    <section class="gallery-section page-section">
        <div class="container">
            <h1 class="page-title">Galeri Kegiatan Sekolah</h1>
            <p class="page-description">Dokumentasi berbagai kegiatan, fasilitas, dan prestasi sekolah kami.</p>

            <?php if (!empty($gallery_items)):
                // Cek jika ada error koneksi database dari functions.php
                if (isset($gallery_items['db_error'])) {
                    echo "<p>Error: Tidak bisa mengambil data galeri dari database.</p>";
                } else {
            ?>
                <div class="gallery-grid">
                    <?php foreach($gallery_items as $item): ?>
                    <div class="gallery-card">
                        <div class="gallery-image">
                            <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                        </div>
                        <div class="gallery-content">
                            <h3 class="gallery-title"><?php echo htmlspecialchars($item['title']); ?></h3>
                            <p class="gallery-category"><?php echo ucfirst(htmlspecialchars($item['category'])); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php 
                }
            else: ?>
                <p>Belum ada foto di galeri untuk ditampilkan.</p>
            <?php endif; ?>

        </div>
    </section>
</main>

<?php include 'components/footer.php'; ?>