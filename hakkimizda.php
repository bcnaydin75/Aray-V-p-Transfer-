<?php include 'header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Hakkımızda</h1>
    </div>
</section>

<section class="container">
    <div class="about-premium-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; margin-bottom: 80px;">
        <div class="about-text reveal">
            <h2 style="color: var(--primary-gold); font-size: 2.5rem; margin-bottom: 30px; text-transform: uppercase;">VIP Taşımacılıkta Standartları Belirliyoruz</h2>
            <p style="color: var(--text-grey); font-size: 1.15rem; line-height: 1.8; margin-bottom: 20px;">
                STYLE VIP olarak, kurulduğumuz günden bu yana lüks araç kiralama sektöründe sadece ulaşım değil, bir yaşam tarzı sunuyoruz. Bursa İnegöl merkezli operasyonumuzla, Türkiye'nin dört bir yanındaki seçkin misafirlerimize en üst düzey konforu ve güvenliği sağlıyoruz.
            </p>
            <p style="color: var(--text-grey); font-size: 1.15rem; line-height: 1.8;">
                Vizyonumuz, her seyahati unutulmaz bir deneyime dönüştürmek ve sektördeki liderliğimizi teknolojiyle birleşen geleneksel lüks anlayışımızla sürdürmektir.
            </p>
        </div>
        <div class="about-img reveal" style="margin-top: 40px;">
            <img src="uploads/hakkimizda.png" alt="Lüks VIP Araç" style="border-radius: 20px; border: 3px solid var(--primary-gold); box-shadow: 0 20px 40px rgba(0,0,0,0.6);">
        </div>
    </div>

    <div class="why-us-section" style="margin-bottom: 100px;">
        <h3 style="text-align: center; color: var(--primary-gold); font-size: 2rem; margin-bottom: 50px; text-transform: uppercase;">Neden Biz?</h3>
        <div class="why-us-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <div class="why-item glass-card reveal" style="text-align: center; padding: 40px;">
                <div class="contact-icon" style="margin: 0 auto 20px;">
                    <i class="fa fa-couch" style="font-size: 2.5rem; color: var(--primary-gold);"></i>
                </div>
                <h4 style="margin-bottom: 15px; text-transform: uppercase; color: var(--primary-gold);">Maksimum Konfor</h4>
                <p style="color: var(--text-grey);">Maybach tasarım iç mekanlar, tam deri koltuklar ve son teknoloji eğlence sistemleri.</p>
            </div>
            <div class="why-item glass-card reveal" style="text-align: center; padding: 40px;">
                <div class="contact-icon" style="margin: 0 auto 20px;">
                    <i class="fa fa-shield-alt" style="font-size: 2.5rem; color: var(--primary-gold);"></i>
                </div>
                <h4 style="margin-bottom: 15px; text-transform: uppercase; color: var(--primary-gold);">En Üst Düzey Güvenlik</h4>
                <p style="color: var(--text-grey);">Düzenli bakımları yapılmış genç filo ve profesyonel, deneyimli şoför kadrosu.</p>
            </div>
            <div class="why-item glass-card reveal" style="text-align: center; padding: 40px;">
                <div class="contact-icon" style="margin: 0 auto 20px;">
                    <i class="fa fa-headset" style="font-size: 2.5rem; color: var(--primary-gold);"></i>
                </div>
                <h4 style="margin-bottom: 15px; text-transform: uppercase; color: var(--primary-gold);">7/24 Destek</h4>
                <p style="color: var(--text-grey);">Tüm soru ve talepleriniz için günün her saati yanınızda olan operasyon merkezimiz.</p>
            </div>
        </div>
    </div>
</section>

<script>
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