<?php
session_start();
include 'includes/db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $weight = $_POST['weight'];
    $height = $_POST['height'];
    $bmi = $_POST['bmi'];
    $category = $_POST['category'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO bmi_records (user_id, weight, height, bmi, category) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $weight, $height, $bmi, $category]);
        
        echo "success";
    } catch(PDOException $e) {
        http_response_code(500);
        echo "error: " . $e->getMessage();
    }
} else {
    http_response_code(403);
    echo "unauthorized";
}
?>