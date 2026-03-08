<?php
$page_title = "Profil - BMIapp";
include 'includes/auth_check.php';
include 'includes/header.php';

include 'includes/db_config.php';

// Get user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $date_of_birth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    
    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, date_of_birth = ?, gender = ? WHERE id = ?");
    $stmt->execute([$full_name, $email, $date_of_birth, $gender, $user_id]);
    
    $success = "Profil berhasil diperbarui!";
    
    // Refresh user data
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
}
?>

<div class="container">
    <div class="form-container">
        <h2 style="text-align: center; margin-bottom: 2rem;">Profil Pengguna</h2>
        
        <?php if(isset($success)): ?>
            <div style="background: #e8f5e8; color: #2e7d32; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" class="form-control" value="<?php echo $user['username']; ?>" disabled>
                <small style="color: #666;">Username tidak dapat diubah</small>
            </div>
            
            <div class="form-group">
                <label for="full_name">Nama Lengkap</label>
                <input type="text" id="full_name" name="full_name" class="form-control" value="<?php echo $user['full_name']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="date_of_birth">Tanggal Lahir</label>
                <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" value="<?php echo $user['date_of_birth']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="gender">Jenis Kelamin</label>
                <select id="gender" name="gender" class="form-control" required>
                    <option value="male" <?php echo $user['gender'] == 'male' ? 'selected' : ''; ?>>Laki-laki</option>
                    <option value="female" <?php echo $user['gender'] == 'female' ? 'selected' : ''; ?>>Perempuan</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Tanggal Bergabung</label>
                <input type="text" class="form-control" value="<?php echo date('d M Y', strtotime($user['created_at'])); ?>" disabled>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Perbarui Profil</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>