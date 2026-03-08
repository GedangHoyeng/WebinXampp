// Mobile Navigation Toggle
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
});

// Close mobile menu when clicking on a link
document.querySelectorAll('.nav-link').forEach(n => n.addEventListener('click', () => {
    hamburger.classList.remove('active');
    navMenu.classList.remove('active');
}));

// BMI Calculator Functionality
function calculateBMI() {
    const weight = parseFloat(document.getElementById('weight').value);
    const height = parseFloat(document.getElementById('height').value) / 100; // Convert cm to m
    
    if (!weight || !height) {
        alert('Mohon masukkan berat dan tinggi badan');
        return;
    }
    
    const bmi = weight / (height * height);
    const resultDiv = document.getElementById('bmi-result');
    const bmiValue = document.getElementById('bmi-value');
    const bmiCategory = document.getElementById('bmi-category');
    const bmiDescription = document.getElementById('bmi-description');
    
    bmiValue.textContent = bmi.toFixed(1);
    
    let category = '';
    let description = '';
    let categoryClass = '';
    
    if (bmi < 18.5) {
        category = 'Underweight';
        description = 'Berat badan Anda kurang. Disarankan untuk meningkatkan asupan nutrisi dan konsultasi dengan ahli gizi.';
        categoryClass = 'underweight';
    } else if (bmi >= 18.5 && bmi < 25) {
        category = 'Normal';
        description = 'Berat badan Anda ideal. Pertahankan dengan pola makan sehat dan olahraga teratur.';
        categoryClass = 'normal';
    } else if (bmi >= 25 && bmi < 30) {
        category = 'Overweight';
        description = 'Anda memiliki kelebihan berat badan. Disarankan untuk meningkatkan aktivitas fisik dan mengatur pola makan.';
        categoryClass = 'overweight';
    } else {
        category = 'Obese';
        description = 'Anda mengalami obesitas. Sangat disarankan untuk berkonsultasi dengan dokter atau ahli gizi.';
        categoryClass = 'obese';
    }
    
    bmiCategory.textContent = category;
    bmiCategory.className = `bmi-category ${categoryClass}`;
    bmiDescription.textContent = description;
    
    resultDiv.style.display = 'block';
    
    // Save to database if user is logged in
    if (typeof userId !== 'undefined') {
        saveBMIRecord(weight, height * 100, bmi, category);
    }
}

function saveBMIRecord(weight, height, bmi, category) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'save_bmi.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            console.log('BMI record saved');
        }
    };
    xhr.send(`weight=${weight}&height=${height}&bmi=${bmi}&category=${category}`);
}

// Form Validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            isValid = false;
            input.style.borderColor = 'red';
        } else {
            input.style.borderColor = '#e1e5e9';
        }
    });
    
    return isValid;
}