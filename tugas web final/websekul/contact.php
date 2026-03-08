<?php
// File: contact.php
require_once 'config/functions.php';

// Ambil data dari database
$school_settings = getSchoolSettings();

// Set variabel untuk komponen
$page_title = "Kontak";
$site_title = $school_settings['school_name'] ?? "SMK Negeri 1 Coding";

// Include header
include 'components/header.php';
?>

<main class="main-content">
    <section class="contact-section page-section">
        <div class="container">
            <h1 class="page-title">Hubungi Kami</h1>
            <p class="page-description">Kami senang mendengar dari Anda. Silakan gunakan informasi di bawah ini atau kirim pesan melalui formulir.</p>

            <div class="contact-grid">
                <div class="contact-info">
                    <h3>Informasi Kontak</h3>
                    <p><strong>Alamat:</strong><br><?php echo htmlspecialchars($school_settings['school_address'] ?? 'N/A'); ?></p>
                    <p><strong>Telepon:</strong><br><?php echo htmlspecialchars($school_settings['school_phone'] ?? 'N/A'); ?></p>
                    <p><strong>Email:</strong><br><a href="mailto:<?php echo htmlspecialchars($school_settings['school_email'] ?? '#'); ?>"><?php echo htmlspecialchars($school_settings['school_email'] ?? 'N/A'); ?></a></p>
                    
                    <!-- Tambahkan Google Maps Embed -->
                    <div class="map-container">
                        <iframe 
                            src="https://maps.google.com/maps?q=<?php echo urlencode($school_settings['school_address'] ?? 'Jakarta'); ?>&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                            width="100%" 
                            height="300" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>

                <div class="contact-form">
                    <h3>Kirim Pesan</h3>
                    <form action="#" method="POST">
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Alamat Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="subject">Subjek</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Pesan Anda</label>
                            <textarea id="message" name="message" rows="6" required></textarea>
                        </div>
                        <button type="submit" class="btn-primary">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'components/footer.php'; ?>