<footer>
    <div class="container footer-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 50px; padding: 80px 0 50px;">
        <div class="footer-section">
            <div class="logo"><a href="index.php">Aray Yazılım</a></div>
            <p style="margin-top: 20px; color: var(--text-grey);">Lüks segment araç kiralama ve VIP transfer hizmetlerinde Bursa İnegöl merkezli güvenilir çözüm ortağınız.</p>
        </div>

        <div class="footer-section">
            <h4 style="color: var(--primary-gold); margin-bottom: 25px; text-transform: uppercase;">Hızlı Menü</h4>
            <ul class="footer-links">
                <li style="margin-bottom: 12px;"><a href="index.php">Ana Sayfa</a></li>
                <li style="margin-bottom: 12px;"><a href="index.php#filo">Araç Filomuz</a></li>
                <li style="margin-bottom: 12px;"><a href="hakkimizda.php">Hakkımızda</a></li>
                <li style="margin-bottom: 12px;"><a href="iletisim.php">İletişim</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h4 style="color: var(--primary-gold); margin-bottom: 25px; text-transform: uppercase;">Sosyal Medya</h4>
            <div class="footer-social-icons" style="display: flex; gap: 20px;">
                <a href=""
                    target="_blank"
                    rel="noopener noreferrer">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#"><i class="fab fa-facebook"></i></a>
            </div>
        </div>

        <div class="footer-section">
            <h4 style="color: var(--primary-gold); margin-bottom: 25px; text-transform: uppercase;">Lokasyon</h4>
            <p style="color: var(--text-grey);"><i class="fa fa-map-marker-alt" style="color: var(--primary-gold); margin-right: 10px;"></i> İnegöl / BURSA</p>
        </div>
    </div>

    <div class="footer-bottom" style="text-align: center; padding: 30px 0; border-top: 1px solid var(--surface-light); color: var(--text-grey); font-size: 14px;">
        <div class="container">
            <p>&copy; 2026 Aray Yazılım. Tüm Hakları Saklıdır.</p>
        </div>
    </div>
</footer>

<div class="sticky-bar">
    <a href="tel:+90551 380 16 75" class="sticky-btn btn-call">
        <i class="fa fa-phone"></i> 0551 380 16 75
    </a>
    <a href="https://wa.me/905513801675?text=<?php echo urlencode('Merhaba, Aray Yazılım! Listede olmayan özel bir şehirler arası rota için VIP transfer fiyatı almak istiyorum. Yardımcı olur musunuz?'); ?>" class="sticky-btn btn-wa" target="_blank">
        <i class="fab fa-whatsapp"></i> Özel Rota İçin Fiyat Al
    </a>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const calculators = document.querySelectorAll('.transfer-calculator');

        calculators.forEach((calc, calcIndex) => {
            // Her calculator için benzersiz scope
            const fromSelect = calc.querySelector('.from-select');
            const toSelect = calc.querySelector('.to-select');
            const swapBtn = calc.querySelector('.swap-btn');
            const roundTripToggle = calc.querySelector('.round-trip-toggle');

            // Find the container and elements
            let container = calc.closest('.vehicle-card') || calc.closest('.detail-layout') || calc.parentElement;
            const priceLabelText = container.querySelector('.price-type-text');
            const priceDisplay = container.querySelector('.main-price-display');
            const waBtn = container.querySelector('.btn-whatsapp-dynamic');
            const detailBtn = container.querySelector('.btn-outline-gold'); // "DETAYLARI İNCELE" butonu

            const dailyPrice = parseInt(calc.dataset.daily);
            const transferPrices = JSON.parse(calc.dataset.prices);
            const vehicleName = calc.dataset.name;
            const vehicleId = calc.dataset.id;

            // Her calculator için benzersiz animation frame ID (scope içinde)
            let calcAnimationFrameId = null;

            function updatePrice() {
                // Her seferinde DOM'dan güncel değerleri al
                // fromSelect readonly input, swap durumunda value değişebilir
                const fromLoc = fromSelect.value || 'İnegöl';
                const toLoc = toSelect.value;
                const isRoundTrip = roundTripToggle.checked;

                // Fiyat alanını hesaplama başlangıcında temizle
                if (priceDisplay) {
                    priceDisplay.innerHTML = `<span style="opacity: 0.6;">Hesaplanıyor...</span>`;
                }

                let basePrice = dailyPrice; // Başlangıç fiyatı (günlük kiralama)
                let priceType = "Günlük Kiralama:";
                let isTransfer = false;

                // Console log için rota bilgisi
                const route1 = `${fromLoc}-${toLoc}`;
                const route2 = `${toLoc}-${fromLoc}`;
                console.log(`[Calculator ${calcIndex}] Seçilen Rota: ${route1} veya ${route2}`);

                // 1. ÖNCE ROTA KONTROLÜ: Rota seçili mi ve geçerli mi?
                if (toLoc && fromLoc !== toLoc) {
                    // Rota seçilmiş ve farklı lokasyonlar
                    const routePrice = transferPrices[route1] || transferPrices[route2];

                    if (routePrice !== undefined && routePrice !== null) {
                        // Rota bulundu - transfer fiyatı kullan
                        basePrice = routePrice;
                        isTransfer = true;
                        priceType = "Transfer Ücreti:";
                        console.log(`[Calculator ${calcIndex}] Rota bulundu! Fiyat: ${basePrice} TL`);
                    } else {
                        // Rota bulunamadı - günlük kiralama fiyatına dön
                        basePrice = dailyPrice;
                        isTransfer = false;
                        priceType = "Günlük Kiralama:";
                        console.log(`[Calculator ${calcIndex}] Rota bulunamadı! Günlük fiyat kullanılıyor: ${basePrice} TL`);
                    }
                } else if (toLoc && fromLoc === toLoc) {
                    // Aynı lokasyon seçilmiş
                    basePrice = 0;
                    priceType = "Aynı lokasyon seçilemez";
                    isTransfer = false;
                    console.log(`[Calculator ${calcIndex}] Aynı lokasyon seçildi! Fiyat: 0 TL`);
                } else if (!toLoc) {
                    // Nereye seçilmemiş - günlük kiralama
                    basePrice = dailyPrice;
                    priceType = "Günlük Kiralama:";
                    isTransfer = false;
                    console.log(`[Calculator ${calcIndex}] Nereye seçilmedi! Günlük fiyat: ${basePrice} TL`);
                }

                // 2. GİDİŞ-DÖNÜŞ KONTROLÜ: Her durumda kontrol et (rota bulunsa da bulunmasa da)
                let finalPrice = basePrice;
                if (isRoundTrip && basePrice > 0) {
                    finalPrice = Math.round(basePrice * 1.8);
                    console.log(`[Calculator ${calcIndex}] Gidiş-Dönüş aktif! ${basePrice} TL x 1.8 = ${finalPrice} TL`);
                } else if (isRoundTrip && basePrice === 0) {
                    // Aynı lokasyon seçilmişse gidiş-dönüş uygulanmaz
                    finalPrice = 0;
                    console.log(`[Calculator ${calcIndex}] Gidiş-Dönüş aktif ama aynı lokasyon seçildiği için uygulanmadı.`);
                }

                console.log(`[Calculator ${calcIndex}] Final Fiyat: ${finalPrice} TL | Transfer: ${isTransfer} | Gidiş-Dönüş: ${isRoundTrip}`);

                // CountUp Animation
                animateValue(priceDisplay, finalPrice, isTransfer);

                // Update Labels
                if (priceLabelText) priceLabelText.textContent = priceType;

                // Update Visibility of WhatsApp Button
                if (waBtn) {
                    if (waBtn.classList.contains('detail-whatsapp-btn')) {
                        // Detail button is always visible
                        waBtn.classList.add('visible');
                    } else if (isTransfer) {
                        waBtn.classList.add('visible');
                    } else {
                        waBtn.classList.remove('visible');
                    }
                }

                // Update WhatsApp Message
                updateWhatsApp(waBtn, vehicleName, fromLoc, toLoc, isRoundTrip, finalPrice, isTransfer);

                // Update Detail Button Link (index.php only)
                updateDetailButtonLink(detailBtn, vehicleId, fromLoc, toLoc, isRoundTrip);
            }

            function updateDetailButtonLink(btn, carId, from, to, roundTrip) {
                if (!btn || !carId) return;

                let link = `detay.php?id=${carId}`;
                if (from && to) {
                    link += `&from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}`;
                    if (roundTrip) {
                        link += `&roundtrip=1`;
                    } else {
                        link += `&roundtrip=0`;
                    }
                }
                btn.href = link;
            }

            function animateValue(displayElement, end, isTransfer) {
                if (!displayElement) return;

                // Önceki animasyonu iptal et (bu calculator'ın kendi ID'si)
                if (calcAnimationFrameId) {
                    cancelAnimationFrame(calcAnimationFrameId);
                    calcAnimationFrameId = null;
                }

                // Mevcut fiyatı doğru şekilde parse et (tüm rakamları al)
                const currentText = displayElement.textContent || displayElement.innerText || '';

                // "Hesaplanıyor..." durumunda veya geçersiz değerde dailyPrice kullan
                let start = dailyPrice;
                if (currentText && !currentText.includes('Hesaplanıyor')) {
                    const numbersOnly = currentText.replace(/[^\d]/g, '');
                    if (numbersOnly && numbersOnly.length > 0) {
                        start = parseInt(numbersOnly);
                    }
                }

                const duration = 500;
                let startTimestamp = null;

                displayElement.classList.add('counting');

                const step = (timestamp) => {
                    if (!startTimestamp) startTimestamp = timestamp;
                    const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                    const current = Math.floor(progress * (end - start) + start);

                    displayElement.innerHTML = `${current.toLocaleString('tr-TR')} ₺ <small style="font-size: 14px; font-weight: 400; color: var(--text-grey);">${isTransfer ? '' : '/ Gün'}</small>`;

                    if (progress < 1) {
                        calcAnimationFrameId = window.requestAnimationFrame(step);
                    } else {
                        displayElement.classList.remove('counting');
                        calcAnimationFrameId = null;
                    }
                };
                calcAnimationFrameId = window.requestAnimationFrame(step);
            }

            function updateWhatsApp(btn, car, from, to, roundTrip, price, isTransfer) {
                if (!btn) return;

                let message = "";
                const formattedPrice = price.toLocaleString('tr-TR');

                // Rota seçildiyse (NEREDEN ve NEREYE dolu ise) yeni format
                if (isTransfer && from && to) {
                    const directionText = roundTrip ? "GİDİŞ-DÖNÜŞ" : "Tek Yön";
                    message = `Merhaba, ${car} ile ${from} - ${to} (${directionText}) rotası için ${formattedPrice} TL üzerinden REZERVASYON OLUŞTURMAK İSTİYORUM. Müsaitlik durumunu kontrol eder misiniz?`;
                } else {
                    // Günlük Kiralama durumu (rota seçilmediyse)
                    message = `Merhaba, ${car} ile Günlük Kiralama (${formattedPrice} TL/Gün) için REZERVASYON OLUŞTURMAK İSTİYORUM. Müsaitlik durumunu kontrol eder misiniz?`;
                }

                // URL encode ile Türkçe karakter ve boşluk sorununu gider
                btn.href = `https://wa.me/905513801675?text=${encodeURIComponent(message)}`;
            }

            // Swap butonu - Nereden ve Nereye değerlerini karşılıklı yer değiştir
            if (swapBtn) {
                swapBtn.addEventListener('click', function() {
                    const currentFrom = fromSelect.value || 'İnegöl';
                    const currentTo = toSelect.value;

                    // Eğer Nereye boşsa swap yapma
                    if (!currentTo || currentTo === '') {
                        console.log(`[Calculator ${calcIndex}] Nereye seçilmedi, swap yapılamaz!`);
                        return;
                    }

                    // Swap: Değerleri karşılıklı yer değiştir
                    const temp = currentFrom;

                    // fromSelect readonly input ise value'yu güncelle ve görsel olarak refresh et
                    if (fromSelect.tagName === 'INPUT') {
                        // Readonly input'un value'sunu güncelle
                        fromSelect.value = currentTo;
                        // Görsel güncelleme için attribute'u da güncelle
                        fromSelect.setAttribute('value', currentTo);
                        // Blur ve focus ile görsel refresh
                        fromSelect.blur();
                        fromSelect.focus();
                        fromSelect.blur();
                    } else {
                        fromSelect.value = currentTo;
                    }

                    // toSelect'te İnegöl seçeneği yoksa ekle (swap sonrası İnegöl'e dönülecekse)
                    if (temp === 'İnegöl') {
                        let inegolOption = Array.from(toSelect.options).find(opt => opt.value === 'İnegöl');
                        if (!inegolOption) {
                            inegolOption = document.createElement('option');
                            inegolOption.value = 'İnegöl';
                            inegolOption.textContent = 'İnegöl';
                            toSelect.insertBefore(inegolOption, toSelect.firstChild.nextSibling); // "Seçiniz..." sonrasına ekle
                        }
                    }

                    // toSelect değerini güncelle
                    toSelect.value = temp;

                    // Change event'ini manuel tetikle (görsel güncelleme için)
                    const changeEvent = new Event('change', {
                        bubbles: true
                    });
                    toSelect.dispatchEvent(changeEvent);

                    // Swap sonrası manuel olarak fiyat hesaplamayı tetikle
                    console.log(`[Calculator ${calcIndex}] Swap butonu tıklandı! Yeni rota: ${fromSelect.value} -> ${toSelect.value}`);

                    // Hemen updatePrice çağır (DOM güncellemesi tamamlandı)
                    updatePrice();
                });
            }

            // Event listeners - Her değişiklikte updatePrice() tetiklenmeli
            // fromSelect readonly input olduğu için change event'i olmayabilir, ama yine de dinleyelim
            if (fromSelect.tagName === 'INPUT') {
                // Readonly input için input event'i çalışmaz, sadece toSelect değişikliklerini dinleyelim
            } else {
                fromSelect.addEventListener('change', function() {
                    console.log(`[Calculator ${calcIndex}] Nereden değişti: ${fromSelect.value}`);
                    updatePrice();
                });
            }

            toSelect.addEventListener('change', function() {
                console.log(`[Calculator ${calcIndex}] Nereye değişti: ${toSelect.value}`);
                updatePrice();
            });
            toSelect.addEventListener('input', function() {
                console.log(`[Calculator ${calcIndex}] Nereye input: ${toSelect.value}`);
                updatePrice();
            });

            roundTripToggle.addEventListener('change', function() {
                console.log(`[Calculator ${calcIndex}] Gidiş-Dönüş değişti: ${roundTripToggle.checked}`);
                updatePrice();
            });
            roundTripToggle.addEventListener('input', function() {
                console.log(`[Calculator ${calcIndex}] Gidiş-Dönüş input: ${roundTripToggle.checked}`);
                updatePrice();
            });

            // Check URL parameters for detail page (detay.php)
            if (window.location.pathname.includes('detay.php')) {
                const urlParams = new URLSearchParams(window.location.search);
                const urlFrom = urlParams.get('from');
                const urlTo = urlParams.get('to');
                const urlRoundTrip = urlParams.get('roundtrip');

                if (urlFrom) {
                    fromSelect.value = urlFrom;
                }
                if (urlTo) {
                    toSelect.value = urlTo;
                }
                if (urlRoundTrip === '1') {
                    roundTripToggle.checked = true;
                }
            }

            // Initial call to set up the button and message
            updatePrice();
        });
    });
</script>

</body>

</html>