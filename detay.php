<?php
require_once 'araclar.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$arac = null;

foreach ($araclar as $item) {
    if ($item['id'] === $id) {
        $arac = $item;
        break;
    }
}

if (!$arac) {
    header("Location: index.php");
    exit;
}

include 'header.php';
?>

<section class="page-header">
    <div class="container">
        <h1 style="font-size: clamp(24px, 5vw, 48px); color: var(--primary-gold); text-transform: uppercase;"><?php echo $arac['marka_model']; ?></h1>
    </div>
</section>

<section class="container">
    <div class="detail-layout">
        <!-- Galeri Alanı -->
        <div class="gallery-section">
            <div class="main-img-area">
                <img src="<?php echo $arac['ana_resim']; ?>" alt="<?php echo $arac['marka_model']; ?>" id="mainImg">
            </div>
            <div class="thumbnails-grid">
                <div class="thumbnail active" onclick="changeImg(this, '<?php echo $arac['ana_resim']; ?>')">
                    <img src="<?php echo $arac['ana_resim']; ?>" alt="Ana Görsel">
                </div>
                <?php foreach ($arac['galeri_resimleri'] as $index => $resim): ?>
                    <div class="thumbnail" onclick="changeImg(this, '<?php echo $resim; ?>')">
                        <img src="<?php echo $resim; ?>" alt="Görsel <?php echo $index + 1; ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Bilgi Alanı -->
        <div class="car-specs-sidebar">
            <h2 style="color: var(--primary-gold); margin-bottom: 25px; border-bottom: 1px solid var(--surface-light); padding-bottom: 15px;"> <span style="color: #fff;">Araç Bilgileri</span></h2>

            <div class="spec-list">
                <div class="spec-item">
                    <i class="fa fa-calendar-check"></i>
                    <span class="spec-label">Model Yılı</span>
                    <span class="spec-value"><?php echo $arac['yil']; ?></span>
                </div>
                <!-- <div class="spec-item">
                    <i class="fa fa-road"></i>
                    <span class="spec-label">Kilometre</span>
                    <span class="spec-value"><?php echo $arac['km']; ?></span>
                </div>
                <div class="spec-item">
                    <i class="fa fa-gas-pump"></i>
                    <span class="spec-label">Yakıt Tipi</span>
                    <span class="spec-value"><?php echo $arac['yakit']; ?></span>
                </div>
                <div class="spec-item">
                    <i class="fa fa-cogs"></i>
                    <span class="spec-label">Vites Tipi</span>
                    <span class="spec-value"><?php echo $arac['vites']; ?></span>
                </div> -->
                <div class="spec-item">
                    <i class="fa fa-users"></i>
                    <span class="spec-label">Kapasite</span>
                    <span class="spec-value"><?php echo $arac['kapasite']; ?> Kişilik</span>
                </div>
                <!-- <div class="spec-item" style="border-color: var(--primary-gold); margin-top: 10px;">
                    <i class="fa fa-tag"></i>
                    <span class="spec-label">Günlük Fiyat</span>
                    <span class="spec-value" style="color: var(--primary-gold); font-size: 1.5rem;"><?php echo number_format($arac['gunluk_fiyat'], 0, ',', '.'); ?> ₺</span>
                </div> -->
            </div>

            <!-- Dinamik Transfer Hesaplayıcı (Detay Sayfası) -->
            <div class="transfer-calculator" style="margin-top: 30px;" data-id="<?php echo $arac['id']; ?>" data-daily="<?php echo $arac['gunluk_fiyat']; ?>" data-prices='<?php echo json_encode($arac['transfer_fiyatlari']); ?>' data-name="<?php echo $arac['marka_model']; ?>">
                <div class="calc-title">
                    <i class="fa fa-calculator"></i> Dinamik Transfer Hesaplayıcı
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
                        <span class="toggle-label">Gidiş-Dönüş (x2)</span>
                        <div class="switch">
                            <input type="checkbox" class="round-trip-toggle">
                            <span class="slider"></span>
                        </div>
                    </label>
                </div>

                <div style="margin-top: 20px; text-align: center; border-top: 1px solid var(--surface-light); padding-top: 15px;">
                    <span class="price-type-text">Günlük Kiralama:</span>
                    <div class="price-tag main-price-display" style="font-size: 32px;">
                        <?php echo number_format($arac['gunluk_fiyat'], 0, ',', '.'); ?> ₺
                        <small style="font-size: 14px; font-weight: 400; color: var(--text-grey);">/ Gün</small>
                    </div>
                </div>
            </div>

            <!-- Akıllı Butonlar -->
            <div class="card-btns">
                <a href="#" class="btn btn-whatsapp-dynamic detail-whatsapp-btn visible" target="_blank">
                    <i class="fab fa-whatsapp"></i> WHATSAPP İLE RANDEVU AL
                </a>
            </div>
        </div>
    </div>

    <!-- Açıklama ve Özellikler -->
    <div style="margin-bottom: 100px;">
        <div style="background: var(--card-bg); padding: 40px; border-radius: 15px; border: 1px solid var(--surface-light); margin-bottom: 50px;">
            <h3 style="color: var(--primary-gold); margin-bottom: 20px;">Araç Hakkında</h3>
            <p style="color: var(--text-grey); font-size: 1.1rem; line-height: 1.8;"><?php echo $arac['aciklama']; ?></p>
        </div>

        <h3 style="color: var(--primary-gold); margin-bottom: 30px;">Premium Özellikler</h3>
        <ul style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px;">
            <?php foreach ($arac['ozellikler'] as $ozellik): ?>
                <li style="background: var(--card-bg); padding: 15px 25px; border-radius: 10px; border-left: 4px solid var(--primary-gold); display: flex; align-items: center; gap: 12px;">
                    <i class="fa fa-check-circle" style="color: var(--primary-gold);"></i>
                    <?php echo $ozellik; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<script>
    function changeImg(element, src) {
        const mainImg = document.getElementById('mainImg');
        mainImg.style.opacity = '0.2';
        setTimeout(() => {
            mainImg.src = src;
            mainImg.style.opacity = '1';
        }, 250);

        document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
        element.classList.add('active');
    }
</script>

<?php include 'footer.php'; ?>