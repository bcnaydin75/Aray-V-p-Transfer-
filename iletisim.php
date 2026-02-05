<?php include 'header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Bizimle İletişime Geçin</h1>
    </div>
</section>

<section class="container" style="margin-bottom: 80px; padding-top: 60px;">
    <!-- Glassmorphism Contact Boxes -->
    <div class="contact-boxes">
        <div class="contact-box glass-card">
            <div class="contact-icon">
                <i class="fa fa-user-tie"></i>
            </div>
            <h3>Yönetim</h3>
            <p>Aray Yazılım</p>

        </div>

        <div class="contact-box glass-card">
            <div class="contact-icon">
                <i class="fa fa-phone-alt"></i>
            </div>
            <h3>İletişim Hattı</h3>
            <p>+90 551 380 16 75</p>
            <p>7/24 VIP Destek</p>
        </div>

        <div class="contact-box glass-card">
            <div class="contact-icon">
                <i class="fa fa-envelope-open-text"></i>
            </div>
            <h3>E-posta</h3>
            <p>arayyazilim@gmail.com</p>

        </div>
    </div>

    <!-- Adres ve Harita Bölümü -->
    <div class="contact-address-row" style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px; margin-top: 50px;">
        <div class="address-info glass-card" style="padding: 40px; border-radius: 15px;">
            <h3 style="color: var(--primary-gold); margin-bottom: 20px; text-transform: uppercase;">Merkez Ofisimiz</h3>
            <p style="color: var(--text-grey); font-size: 1.1rem; line-height: 2;">
                <i class="fa fa-map-marker-alt" style="color: var(--primary-gold); margin-right: 10px;"></i>
                İnegöl / BURSA
            </p>
            <hr style="border: 0; border-top: 1px solid var(--surface-light); margin: 25px 0;">
        </div>

        <div class="map-container reveal" style="margin-bottom: 0;">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d48785.44191572036!2d29.475!3d40.078!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cb4187f35b9087%3A0x6b45065c719e79d!2zxLBuZWfDtmwsIEJ1cnNh!5e0!3m2!1str!2str!4v1700000000000!5m2!1str!2str"
                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
            </iframe>
        </div>
    </div>
</section>

<script>
    // Scroll Reveal Efekti
    function reveal() {
        var reveals = document.querySelectorAll(".reveal");
        for (var i = 0; i < reveals.length; i++) {
            var windowHeight = window.innerHeight;
            var elementTop = reveals[i].getBoundingClientRect().top;
            var elementVisible = 150;
            if (elementTop < windowHeight - elementVisible) {
                reveals[i].classList.add("active");
            }
        }
    }
    window.addEventListener("scroll", reveal);
    window.addEventListener("load", reveal);
</script>

<?php include 'footer.php'; ?>