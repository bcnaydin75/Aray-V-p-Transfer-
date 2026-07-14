# Aray VIP Transfer

Lüks araç kiralama ve VIP transfer hizmetleri için geliştirilmiş kurumsal web sitesi.

Bursa İnegöl merkezli hizmet modeli; günlük kiralama ve rota bazlı transfer fiyatlandırması ile çalışır.

---

## Özellikler

- Premium, mobil uyumlu arayüz (altın tonları)
- VIP araç filosu ve detay sayfaları
- Dinamik transfer hesaplayıcı (gidiş / gidiş-dönüş)
- 15+ destinasyon için rota bazlı fiyatlandırma
- WhatsApp üzerinden hızlı rezervasyon
- Google Maps ve sosyal medya entegrasyonu

---

## Teknolojiler

| Katman | Teknoloji |
|--------|-----------|
| Backend | PHP |
| Frontend | HTML5, CSS3, JavaScript |
| Veri | PHP dizileri (`araclar.php`) — veritabanı gerekmez |
| İkonlar | Font Awesome 6 |
| Ortam | Apache (XAMPP) |

---

## Yerel kurulum (XAMPP)

Proje şu an **yerel ortamda XAMPP** ile çalışacak şekilde hazırlanmıştır.

### Gereksinimler

- [XAMPP](https://www.apachefriends.org/) (Apache + PHP)
- Modern bir tarayıcı

### Adımlar

1. XAMPP Control Panel üzerinden **Apache** servisini başlatın.
2. Proje klasörünün şu yolda olduğundan emin olun:

   ```text
   C:\xampp\htdocs\aa
   ```

3. Tarayıcıda açın:

   ```text
   http://localhost/aa/
   ```

4. Sayfalar:
   - Ana sayfa: `http://localhost/aa/index.php`
   - Hakkımızda: `http://localhost/aa/hakkimizda.php`
   - İletişim: `http://localhost/aa/iletisim.php`
   - Araç detay: `http://localhost/aa/detay.php?id=1`

> **Not:** MySQL / phpMyAdmin kurulumu gerekmez. Araç ve fiyat verileri `araclar.php` dosyasında tutulur.

### Klasör adını değiştirmek

Projeyi `htdocs` altında farklı bir klasöre taşırsanız (ör. `Aray-Vip-Transfer`), adresi buna göre güncelleyin:

```text
http://localhost/Aray-Vip-Transfer/
```

---

## Proje yapısı

```text
aa/
├── index.php          # Ana sayfa — filo ve transfer hesaplayıcı
├── header.php         # Ortak header / navigasyon
├── footer.php         # Footer ve istemci tarafı JS
├── araclar.php        # Merkezi araç ve fiyat verisi
├── detay.php          # Araç detay sayfası
├── hakkimizda.php     # Hakkımızda
├── iletisim.php       # İletişim
├── style.css          # Ana stiller
├── favicon.ico        # Site ikonu
└── uploads/           # Yerel görseller
```

---

## Geliştirici

**Burakcan Aydın**  
Selçuk Üniversitesi — Bilgisayar Programcılığı  
Aray Yazılım

- E-posta: arayyazilim@gmail.com
- Telefon: +90 551 380 16 75
- Depo: [github.com/bcnaydin75/Aray-V-p-Transfer-](https://github.com/bcnaydin75/Aray-V-p-Transfer-)

---

## Lisans

Bu proje Aray Yazılım tarafından geliştirilmiştir. Tüm hakları saklıdır.
