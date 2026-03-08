<?php
$page_title = "Edukasi Kesehatan - BMIapp";
include 'includes/header.php';

include 'includes/db_config.php';
$stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC");
$articles = $stmt->fetchAll();
?>

<div class="container">
    <h1 style="text-align: center; margin-bottom: 2rem;">Edukasi Kesehatan</h1>
    
    <div class="articles-grid">
        <?php foreach($articles as $article): ?>
        <div class="article-card" id="article-<?php echo $article['id']; ?>">
            <div class="article-image">
                <?php echo substr($article['title'], 0, 1); ?>
            </div>
            <div class="article-content">
                <h3><?php echo $article['title']; ?></h3>
                <p><strong>Kategori:</strong> <?php echo $article['category']; ?></p>
                <p><?php echo nl2br($article['content']); ?></p>
                <p style="color: #666; font-size: 0.9rem; margin-top: 1rem;">
                    Diposting pada: <?php echo date('d M Y', strtotime($article['created_at'])); ?>
                </p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>