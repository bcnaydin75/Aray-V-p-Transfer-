<?php
require_once 'araclar.php';
include 'header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Aray Yazılım Yolculuk Deneyiminde Zirve</h1>
        <p>Lüks, konfor ve güvenliği Bursa İnegöl merkezli hizmetimizle tüm Türkiye'ye sunuyoruz.</p>
        <div style="margin-top: 40px;">
            <a href="#filo" class="btn">Filoyu Keşfet</a>
        </div>
    </div>
</section>

<!-- Araç Filosu Section -->
<section class="container reveal" id="filo">
    <div class="section-title">
        <h2>Seçkin Araç Filomuz</h2>
        <p style="color: var(--text-grey);">İhtiyacınıza uygun lüks segment araçlar</p>
    </div>

    <div class="vehicle-grid">
        <?php foreach ($araclar as $arac): ?>
            <div class="vehicle-card">
                <div class="vehicle-img">
                    <img src="<?php echo $arac['ana_resim']; ?>" alt="<?php echo $arac['marka_model']; ?>">
                </div>
                <div class="vehicle-info">
                    <h3><?php echo $arac['marka_model']; ?></h3>
                    <!-- Kapasite ve Yakıt İkonları -->
                    <div class="card-specs">
                        <span><i class="fa fa-users"></i> <?php echo $arac['kapasite']; ?> Kişilik</span>
                        <span><i class="fa fa-gas-pump"></i> <?php echo $arac['yakit']; ?></span>
                    </div>

                    <!-- Dinamik Transfer Hesaplayıcı -->
                    <div class="transfer-calculator" data-id="<?php echo $arac['id']; ?>" data-daily="<?php echo $arac['gunluk_fiyat']; ?>" data-prices='<?php echo json_encode($arac['transfer_fiyatlari']); ?>' data-name="<?php echo $arac['marka_model']; ?>">
                        <div class="calc-title">
                            <i class="fa fa-calculator"></i> Transfer Hesaplayıcı
                        </div>
                        <div class="calc-selects">
                            <div class="calc-select-group">
                                <label>Nereden</label>
                                <input type="text" class="calc-select from-select" value="İnegöl" readonly style="background: rgba(212, 175, 55, 0.1); cursor: not-allowed; color: var(--text-white);">
                            </div>
                            <button class="swap-btn" type="button" title="Yön Değiştir">
                                <i class="fas fa-exchange-alt"></i>
                            </button>
                            <div class="calc-select-group">
                                <label>Nereye</label>
                                <select class="calc-select to-select">
                                    <option value="">Seçiniz...</option>
                                    <?php
                                    $destinations = ["İstanbul Havaalanı", "Sabiha Gökçen Havaalanı", "İstanbul Avrupa Bölgesi", "İstanbul Anadolu Bölgesi", "Bursa Otobüs Terminali", "Yenişehir Havaalanı", "Bilecik Merkez", "İznik Merkez", "Kütahya Merkez", "Eskişehir Merkez", "Bursa Mudanya", "Bursa Nilüfer", "Oylat Kaplıcaları", "Uludağ Kayak Merkezi", "Yalova Merkez"];
                                    foreach ($destinations as $dest): ?>
                                        <option value="<?php echo $dest; ?>"><?php echo $dest; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="calc-controls">
                            <label class="toggle-container">
                                <span class="toggle-label">Gidiş-Dönüş</span>
                                <div class="switch">
                                    <input type="checkbox" class="round-trip-toggle">
                                    <span class="slider"></span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="card-footer" style="flex-direction: column; align-items: flex-start;">
                        <span class="price-type-text">Günlük Kiralama:</span>
                        <div class="price-tag main-price-display">
                            <?php echo number_format($arac['gunluk_fiyat'], 0, ',', '.'); ?> ₺
                            <small style="font-size: 14px; font-weight: 400; color: var(--text-grey);">/ Gün</small>
                        </div>

                        <div class="card-btns">
                            <a href="detay.php?id=<?php echo $arac['id']; ?>" class="btn btn-outline-gold">DETAYLARI İNCELE</a>
                            <a href="#" class="btn btn-whatsapp-dynamic card-whatsapp-btn" target="_blank">
                                <i class="fab fa-whatsapp"></i> WHATSAPP İLE REZERVE ET
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
    // Scroll Reveal Script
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