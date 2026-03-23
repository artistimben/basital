<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class ExchangeRate extends Model
{
    protected $fillable = ['currency_code', 'rate'];

    /**
     * TCMB'den güncel USD/EUR kurlarını çekip tabloya yazar.
     * XML import öncesi çağrılarak satış fiyatı güncel kurla hesaplanır.
     */
    public static function syncFromTcmb(): bool
    {
        try {
            $response = Http::timeout(10)->get('https://www.tcmb.gov.tr/kurlar/today.xml');
            if (!$response->ok()) {
                return false;
            }
            $xml = @simplexml_load_string($response->body());
            if (!$xml) {
                return false;
            }
            $wanted = ['USD', 'EUR'];
            foreach ($xml->Currency as $currency) {
                $code = (string) $currency['CurrencyCode'];
                if (!in_array($code, $wanted, true)) {
                    continue;
                }
                $forexSelling = str_replace(',', '.', (string) $currency->ForexSelling);
                $rate = (float) $forexSelling;
                if ($rate <= 0) {
                    continue;
                }
                static::updateOrCreate(
                    ['currency_code' => $code],
                    ['rate' => $rate]
                );
            }
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
