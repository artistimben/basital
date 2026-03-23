<?php

return [

    /*
    |--------------------------------------------------------------------------
    | URL’den XML indirme (admin “URL’den İndir”)
    |--------------------------------------------------------------------------
    |
    | Büyük ürün listeleri için süre sınırı yüksiktir. API tarafında saat/IP
    | kotası varsa sunucu çok küçük bir gövde (ör. birkaç yüz bayt) dönebilir;
    | min_expected_bytes altındaki yanıtlar kaydedilmez.
    |
    */
    'download_timeout' => (int) env('XML_IMPORT_DOWNLOAD_TIMEOUT', 600),

    'connect_timeout' => (int) env('XML_IMPORT_CONNECT_TIMEOUT', 60),

    /**
     * Bu değerin altındaki ham yanıt “tam liste” sayılmaz (0 = kontrol yok).
     */
    'min_expected_bytes' => (int) env('XML_IMPORT_MIN_EXPECTED_BYTES', 2048),

    /**
     * HTTPS sertifika doğrulaması (güvenlik için varsayılan true).
     */
    'verify_peer' => (bool) env('XML_IMPORT_VERIFY_PEER', true),
    'verify_peer_name' => (bool) env('XML_IMPORT_VERIFY_PEER_NAME', true),

];
