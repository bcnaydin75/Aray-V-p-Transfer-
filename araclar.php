<?php
// VIP Araç Kiralama - Merkezi Veri Kaynağı

$araclar = [
    [
        'id' => 1,
        'marka' => 'Mercedes-Benz',
        'model' => 'V-Class Extra Long VIP',
        'marka_model' => 'Mercedes-Benz V-Class Extra Long VIP',
        'yil' => 2024,
        'km' => '5.000 KM',
        'yakit' => 'Hibrit',
        'vites' => 'Otomatik',
        'kapasite' => 9,
        'gunluk_fiyat' => 5500,
        'ana_resim' => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1200&q=80',
        'galeri_resimleri' => [
            'https://images.unsplash.com/photo-1551816230-ef5deaed4a26?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1517030330234-94c4fa948ec3?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1551816230-ef5deaed4a26?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1517030330234-94c4fa948ec3?auto=format&fit=crop&w=800&q=80'
        ],
        'ozellikler' => ['Buzdolabı', 'Maybach Koltuk', 'Apple TV', 'Playstation 5', 'Minibar', 'Ara Bölme'],
        'transfer_fiyatlari' => [
            // İnegöl'den diğer yerlere
            "İnegöl-İstanbul Havaalanı" => 16000,
            "İnegöl-Sabiha Gökçen Havaalanı" => 13000,
            "İnegöl-İstanbul Avrupa Bölgesi" => 16000,
            "İnegöl-İstanbul Anadolu Bölgesi" => 13000,
            "İnegöl-Bursa Otobüs Terminali" => 5000,
            "İnegöl-Yenişehir Havaalanı" => 5000,
            "İnegöl-Bilecik Merkez" => 7000,
            "İnegöl-İznik Merkez" => 8000,
            "İnegöl-Kütahya Merkez" => 6000,
            "İnegöl-Eskişehir Merkez" => 10000,
            "İnegöl-Bursa Mudanya" => 5000,
            "İnegöl-Bursa Nilüfer" => 6000,
            "İnegöl-Oylat Kaplıcaları" => 4000,
            "İnegöl-Uludağ Kayak Merkezi" => 6000,
            "İnegöl-Yalova Merkez" => 8000,
            // Ters yönler (diğer yerlerden İnegöl'e)
            "İstanbul Havaalanı-İnegöl" => 16000,
            "Sabiha Gökçen Havaalanı-İnegöl" => 13000,
            "İstanbul Avrupa Bölgesi-İnegöl" => 16000,
            "İstanbul Anadolu Bölgesi-İnegöl" => 13000,
            "Bursa Otobüs Terminali-İnegöl" => 5000,
            "Yenişehir Havaalanı-İnegöl" => 5000,
            "Bilecik Merkez-İnegöl" => 7000,
            "İznik Merkez-İnegöl" => 8000,
            "Kütahya Merkez-İnegöl" => 6000,
            "Eskişehir Merkez-İnegöl" => 10000,
            "Bursa Mudanya-İnegöl" => 5000,
            "Bursa Nilüfer-İnegöl" => 6000,
            "Oylat Kaplıcaları-İnegöl" => 4000,
            "Uludağ Kayak Merkezi-İnegöl" => 6000,
            "Yalova Merkez-İnegöl" => 8000,
        ],
        'aciklama' => 'Özel tasarım Maybach iç dizaynı ile iş seyahatlerinizde veya özel günlerinizde konforun zirvesini yaşayın. Geniş iç hacmi ve lüks detayları ile gerçek bir VIP deneyimi sunar.'
    ],

];
