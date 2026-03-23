<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExchangeRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ExchangeRateController extends Controller
{
    /**
     * Döviz kurları ayar sayfası.
     */
    public function index()
    {
        $rates = ExchangeRate::orderBy('currency_code')->get();

        return view('admin.exchange-rates.index', compact('rates'));
    }

    /**
     * Manuel olarak kurları güncelle.
     */
    public function update(Request $request)
    {
        $request->validate([
            'rates' => 'required|array',
        ]);

        foreach ($request->input('rates', []) as $code => $rate) {
            if ($rate === null || $rate === '') {
                continue;
            }

            ExchangeRate::updateOrCreate(
                ['currency_code' => $code],
                ['rate' => (float) $rate]
            );
        }

        return redirect()
            ->route('admin.exchange-rates.index')
            ->with('success', 'Döviz kurları güncellendi.');
    }

    /**
     * TCMB'den otomatik kur çekme (basit örnek; hata olursa kullanıcıya mesaj döner).
     */
    public function syncTcmb()
    {
        try {
            // TCMB günlük kur XML'i (örnek; gerekirse kendi URL'inle değiştir)
            $response = Http::timeout(10)->get('https://www.tcmb.gov.tr/kurlar/today.xml');

            if (!$response->ok()) {
                return redirect()
                    ->route('admin.exchange-rates.index')
                    ->with('error', 'TCMB servisinden cevap alınamadı.');
            }

            $xml = @simplexml_load_string($response->body());
            if (!$xml) {
                return redirect()
                    ->route('admin.exchange-rates.index')
                    ->with('error', 'TCMB yanıtı çözümlenemedi.');
            }

            // Sadece USD ve EUR örneği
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

                ExchangeRate::updateOrCreate(
                    ['currency_code' => $code],
                    ['rate' => $rate]
                );
            }

            return redirect()
                ->route('admin.exchange-rates.index')
                ->with('success', 'TCMB’den USD/EUR kurları güncellendi.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.exchange-rates.index')
                ->with('error', 'TCMB senkronizasyon hatası: ' . $e->getMessage());
        }
    }
}

