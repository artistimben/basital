<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Kredi kartı / sanal POS
    |--------------------------------------------------------------------------
    |
    | false: Kredi kartı seçildiğinde sipariş oluşturulmaz; bakım bilgisi gösterilir.
    | true : Sipariş oluşturulur, ödeme "beklemede" kalır ve /odeme/{siparis} sayfasına
    |        yönlendirilir (sanal POS formu bu sayfaya entegre edilir).
    |
    */
    'credit_card_enabled' => (bool) env('CREDIT_CARD_PAYMENT_ENABLED', false),

];
