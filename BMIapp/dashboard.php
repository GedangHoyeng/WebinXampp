<?php
$page_title = "Dashboard - BMIapp";
include 'includes/auth_check.php';
include 'includes/header.php';

include 'includes/db_config.php';

// Get user's BMI records
$stmt = $pdo->prepare("SELECT * FROM bmi_records WHERE user_id = ? ORDER BY recorded_at DESC");
$stmt->execute([$user_id]);
$bmi_records = $stmt->fetchAll();

// Get latest BMI
$latest_bmi = $bmi_records[0] ?? null;

// Get total records count
$total_records = count($bmi_records);
?>

<div class="container">
    <h1 style="margin-bottom: 2rem;">Dashboard - Halo, <?php echo $username; ?>!</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_records; ?></div>
            <div class="stat-label">Total Pengecekan BMI</div>
        </div>
        
        <?php if($latest_bmi): ?>
        <div class="stat-card">
            <div class="stat-number"><?php echo $latest_bmi['bmi']; ?></div>
            <div class="stat-label">BMI Terakhir</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-number <?php echo strtolower($latest_bmi['category']); ?>">
                <?php echo $latest_bmi['category']; ?>
            </div>
            <div class="stat-label">Kategori</div>
        </div>
        <?php endif; ?>
    </div>
    
    <div style="background: white; padding: 2rem; border-radius: 15px; margin: 2rem 0;">
        <h2 style="margin-bottom: 1rem;">Riwayat BMI</h2>
        
        <?php if($bmi_records): ?>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="padding: 1rem; text-align: left;">Tanggal</th>
                        <th style="padding: 1rem; text-align: left;">Berat (kg)</th>
                        <th style="padding: 1rem; text-align: left;">Tinggi (cm)</th>
                        <th style="padding: 1rem; text-align: left;">BMI</th>
                        <th style="padding: 1rem; text-align: left;">Kategori</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($bmi_records as $record): ?>
                    <tr style="border-bottom: 1px solid #e1e5e9;">
                        <td style="padding: 1rem;"><?php echo date('d M Y', strtotime($record['recorded_at'])); ?></td>
                        <td style="padding: 1rem;"><?php echo $record['weight']; ?></td>
                        <td style="padding: 1rem;"><?php echo $record['height']; ?></td>
                        <td style="padding: 1rem;"><?php echo $record['bmi']; ?></td>
                        <td style="padding: 1rem;">
                            <span class="<?php echo strtolower($record['category']); ?>">
                                <?php echo $record['category']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <p style="text-align: center; padding: 2rem;">Belum ada riwayat BMI. <a href="bmi-calculator.php">Hitung BMI pertama Anda!</a></p>
        <?php endif; ?>
    </div>
    
    <div style="text-align: center; margin-top: 2rem;">
        <a href="bmi-calculator.php" class="btn btn-primary">Hitung BMI Baru</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>