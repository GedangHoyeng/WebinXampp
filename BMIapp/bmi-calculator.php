<?php
session_start();
$page_title = "Kalkulator BMI - BMIapp";
include 'includes/header.php';

// Include user ID for JavaScript if logged in
if(isset($_SESSION['user_id'])) {
    echo '<script>const userId = ' . $_SESSION['user_id'] . ';</script>';
}
?>

<div class="container">
    <h1 style="text-align: center; margin-bottom: 2rem;">Kalkulator BMI</h1>
    
    <div class="bmi-calculator">
        <form id="bmi-form">
            <div class="form-group">
                <label for="weight">Berat Badan (kg)</label>
                <input type="number" id="weight" class="form-control" step="0.1" min="1" required>
            </div>
            
            <div class="form-group">
                <label for="height">Tinggi Badan (cm)</label>
                <input type="number" id="height" class="form-control" step="0.1" min="1" required>
            </div>
            
            <button type="button" class="btn btn-primary" onclick="calculateBMI()" style="width: 100%;">
                Hitung BMI
            </button>
        </form>
        
        <div id="bmi-result" class="bmi-result" style="display: none;">
            <h3>Hasil BMI Anda</h3>
            <div class="bmi-value">
                <span id="bmi-value" style="font-size: 3rem; font-weight: 700;"></span>
            </div>
            <div id="bmi-category" class="bmi-category"></div>
            <p id="bmi-description" style="margin-top: 1rem;"></p>
        </div>
    </div>
    
    <div class="bmi-info" style="background: white; padding: 2rem; border-radius: 15px; margin-top: 2rem;">
        <h3>Memahami Indeks Massa Tubuh (BMI)</h3>
        <p>BMI adalah ukuran yang digunakan untuk menilai apakah berat badan seseorang sesuai dengan tinggi badannya. Berikut adalah kategori BMI:</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem;">
            <div style="background: #fff3cd; padding: 1rem; border-radius: 8px;">
                <strong>Underweight</strong><br>
                < 18.5
            </div>
            <div style="background: #d1edff; padding: 1rem; border-radius: 8px;">
                <strong>Normal</strong><br>
                18.5 - 24.9
            </div>
            <div style="background: #ffeaa7; padding: 1rem; border-radius: 8px;">
                <strong>Overweight</strong><br>
                25 - 29.9
            </div>
            <div style="background: #ffcccc; padding: 1rem; border-radius: 8px;">
                <strong>Obese</strong><br>
                ≥ 30
            </div>
        </div>
    </div>
</div>

<script src="js/script.js"></script>
<?php include 'includes/footer.php'; ?>