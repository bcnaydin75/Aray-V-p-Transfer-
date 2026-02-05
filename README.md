# 🚗 Style VIP Transfer

> **Lüks Araç Kiralama ve VIP Transfer Hizmetleri için Modern Web Sitesi**

Style VIP Transfer, VIP araç kiralama ve transfer hizmetleri sunan firmalar için geliştirilmiş, şık arayüze sahip bir kurumsal web sitesidir. Bursa İnegöl merkezli hizmet veren firma, lüks segment araçları ile tüm Türkiye'ye hizmet sunmaktadır.

**🌐 Canlı Site:** [araytransfer.gt.tc](https://araytransfer.gt.tc)

---

## ✨ Özellikler

### 🎨 Modern Tasarım
- **Şık ve Profesyonel Arayüz**: Altın tonlarında premium tasarım
- **Mobil Uyumlu Tasarım**: Responsive yapı ile tüm cihazlarda mükemmel görünüm
- **Smooth Animasyonlar**: Scroll reveal efektleri ile etkileşimli kullanıcı deneyimi

### 🚙 VIP Araç Galerisi
- **Seçkin Araç Filosu**: Lüks segment araçların detaylı gösterimi
- **Dinamik Araç Kartları**: Her araç için özel bilgi kartları
- **Görsel Galeri**: Yüksek kaliteli araç görselleri ve detay sayfaları

### 💰 Dinamik Transfer Hesaplayıcı
- **Akıllı Fiyat Hesaplama**: Rota bazlı otomatik fiyat hesaplama
- **Gidiş-Dönüş Seçeneği**: Tek yön veya gidiş-dönüş transfer hesaplama
- **Anlık Fiyat Güncelleme**: Seçimlere göre anlık fiyat güncellemesi
- **Çoklu Rota Desteği**: 15+ farklı destinasyon için özel fiyatlandırma

### 📱 İletişim ve Rezervasyon
- **WhatsApp Entegrasyonu**: Tek tıkla WhatsApp üzerinden rezervasyon
- **İletişim Sayfası**: Detaylı iletişim bilgileri ve harita entegrasyonu
- **Sticky İletişim Çubuğu**: Her zaman erişilebilir iletişim butonları

### 🎯 Kullanıcı Deneyimi
- **Hızlı Navigasyon**: Kolay kullanılabilir menü yapısı
- **Araç Detay Sayfaları**: Her araç için özel detay sayfası
- **Sosyal Medya Entegrasyonu**: Instagram ve Facebook bağlantıları
- **Google Maps Entegrasyonu**: Konum gösterimi için harita desteği

---

## 🛠️ Kullanılan Teknolojiler

- **Backend**: PHP
- **Veritabanı**: MySQL (SQL)
- **Frontend**: HTML5, CSS3, JavaScript
- **İkonlar**: Font Awesome 6.0
- **Harita**: Google Maps API

---

## 📦 Kurulum

### Gereksinimler
- XAMPP (veya benzeri PHP geliştirme ortamı)
- PHP 7.4 veya üzeri
- MySQL/MariaDB
- Modern web tarayıcısı

### Adımlar

1. **Projeyi İndirin**
   ```bash
   git clone [repository-url]
   cd aa
   ```

2. **XAMPP'i Başlatın**
   - XAMPP Control Panel'i açın
   - Apache ve MySQL servislerini başlatın

3. **Projeyi Yerleştirin**
   - Proje dosyalarını `C:\xampp\htdocs\aa` klasörüne kopyalayın
   - (veya mevcut konumda zaten bulunuyorsa bu adımı atlayın)

4. **Veritabanı Kurulumu** (Gerekirse)
   - phpMyAdmin'e giriş yapın: `http://localhost/phpmyadmin`
   - Gerekli tabloları oluşturun (şu an için araçlar `araclar.php` dosyasında statik olarak tanımlı)

5. **Projeyi Çalıştırın**
   - Tarayıcınızda şu adresi açın: `http://localhost/aa`
   - Veya: `http://localhost/aa/index.php`

### Notlar
- Proje şu an için statik veri yapısı kullanmaktadır (`araclar.php`)
- Veritabanı entegrasyonu için `araclar.php` dosyasını MySQL sorguları ile güncelleyebilirsiniz
- `uploads/` klasörü araç görselleri için kullanılmaktadır

---

## 👨‍💻 Geliştirici Notu

Bu proje, **Selçuk Üniversitesi Bilgisayar Programcılığı** bölümü öğrencisi **Burakcan Aydın** tarafından geliştirilmiştir. 

Proje, **Aray Yazılım** bünyesinde bir portfolyo çalışması olarak hayata geçirilmiştir. Modern web teknolojileri kullanılarak, kullanıcı dostu arayüz ve işlevsel özelliklerle donatılmıştır.

---

## 📞 İletişim

### 🌐 Canlı Site
[araytransfer.gt.tc](https://araytransfer.gt.tc)

### 👤 Geliştirici
**Burakcan Aydın**  
Aray Yazılım

### 📧 E-posta
arayyazilim@gmail.com

### 📱 Telefon
+90 551 380 16 75

### 🔗 Sosyal Medya
- [Instagram](https://www.instagram.com/stylevip16_?igsh=MTJhZnozM3dlcmNoNQ==)

---

## 📄 Lisans

Bu proje Aray Yazılım tarafından geliştirilmiştir. Tüm hakları saklıdır.

---

## 🎯 Proje Yapısı

```
aa/
├── index.php          # Ana sayfa
├── header.php         # Header bileşeni
├── footer.php         # Footer bileşeni ve JavaScript kodları
├── araclar.php        # Araç verileri (statik)
├── detay.php          # Araç detay sayfası
├── hakkimizda.php     # Hakkımızda sayfası
├── iletisim.php       # İletişim sayfası
├── style.css          # Ana stil dosyası
├── favicon.ico        # Site ikonu
└── uploads/           # Araç görselleri klasörü
```

---

**⭐ Bu projeyi beğendiyseniz yıldız vermeyi unutmayın!**
