document.addEventListener('DOMContentLoaded', function() {
    // Select all navigation links for smooth scrolling
    const navLinks = document.querySelectorAll('a[href^="index.html#"], .logo[href^="index.html#"], a[href^="#toko"]');

    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            // Ensure it's a hash link on the main page
            if (href.startsWith('#') || href.includes('index.html#')) {
                e.preventDefault();
                const targetId = '#' + href.split('#')[1];
                const targetElement = document.querySelector(targetId);

                if (targetElement) {
                    const headerOffset = 70; // Corresponds to --header-height in CSS
                    const elementPosition = targetElement.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // Handle Login Form Submission
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent actual form submission
            alert('Fitur login belum diimplementasikan.\nIni adalah halaman demo.');
        });
    }
});
