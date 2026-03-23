<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function edit()
    {
        $keys = [
            'footer_title', 'footer_copyright', 'footer_address', 'footer_phone', 'footer_email',
            'footer_social_facebook', 'footer_social_instagram', 'footer_social_twitter', 'footer_social_youtube', 'footer_social_linkedin',
        ];
        $defaults = [
            'footer_title' => 'Basital.com',
            'footer_copyright' => "© 2026 Türkiye'nin Lider Oyuncu Platformu. Tüm Hakları Saklıdır.",
        ];
        $data = [];
        foreach ($keys as $key) {
            $data[$key] = Setting::get($key, $defaults[$key] ?? '');
        }

        $kurumsalJson = Setting::get('footer_links_kurumsal', '');
        $yardimJson = Setting::get('footer_links_yardim', '');
        $data['footer_links_kurumsal'] = $this->parseFooterLinks($kurumsalJson, 'kurumsal');
        $data['footer_links_yardim'] = $this->parseFooterLinks($yardimJson, 'yardim');

        return view('admin.footer.edit', $data);
    }

    private function parseFooterLinks(string $json, string $type): array
    {
        if ($json !== '' && $json !== '[]') {
            $decoded = json_decode($json, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        $get = fn ($key, $default) => trim((string) Setting::get($key, $default)) !== '' ? Setting::get($key, '') : $default;
        if ($type === 'kurumsal') {
            return [
                ['label' => 'Hakkımızda', 'url' => $get('footer_link_about', '/hakkimizda')],
                ['label' => 'İletişim', 'url' => $get('footer_link_contact', '/iletisim')],
                ['label' => 'Kariyer', 'url' => $get('footer_link_career', '/kariyer')],
                ['label' => 'Gizlilik Politikası', 'url' => $get('footer_link_privacy', '/gizlilik')],
                ['label' => 'Kullanım Koşulları', 'url' => $get('footer_link_terms', '/kullanim-kosullari')],
                ['label' => 'Mesafeli Satış Sözleşmesi', 'url' => $get('footer_link_terms_sale', '/mesafeli-satis-sozlesmesi')],
                ['label' => 'Çerez Politikası', 'url' => $get('footer_link_cookie', '/cerez-politikasi')],
                ['label' => 'Banka Hesapları', 'url' => $get('footer_link_bank', '/banka-hesaplari')],
            ];
        }
        return [
            ['label' => 'Sıkça Sorulan Sorular', 'url' => $get('footer_link_faq', '/sss')],
            ['label' => 'İade Koşulları', 'url' => $get('footer_link_returns', '/iade-kosullari')],
            ['label' => 'Bize Ulaşın', 'url' => $get('footer_link_contact', '/iletisim')],
        ];
    }

    public function update(Request $request)
    {
        $request->validate([
            'footer_title' => 'nullable|string|max:255',
            'footer_copyright' => 'nullable|string|max:500',
            'footer_address' => 'nullable|string|max:500',
            'footer_phone' => 'nullable|string|max:100',
            'footer_email' => 'nullable|string|email|max:255',
            'footer_links_kurumsal' => 'nullable|array',
            'footer_links_kurumsal.*.label' => 'nullable|string|max:255',
            'footer_links_kurumsal.*.url' => 'nullable|string|max:500',
            'footer_links_yardim' => 'nullable|array',
            'footer_links_yardim.*.label' => 'nullable|string|max:255',
            'footer_links_yardim.*.url' => 'nullable|string|max:500',
            'footer_social_facebook' => 'nullable|string|max:500',
            'footer_social_instagram' => 'nullable|string|max:500',
            'footer_social_twitter' => 'nullable|string|max:500',
            'footer_social_youtube' => 'nullable|string|max:500',
            'footer_social_linkedin' => 'nullable|string|max:500',
        ]);

        Setting::set('footer_title', $request->input('footer_title', ''));
        Setting::set('footer_copyright', $request->input('footer_copyright', ''));
        Setting::set('footer_address', $request->input('footer_address', ''));
        Setting::set('footer_phone', $request->input('footer_phone', ''));
        Setting::set('footer_email', $request->input('footer_email', ''));
        Setting::set('footer_social_facebook', $request->input('footer_social_facebook', ''));
        Setting::set('footer_social_instagram', $request->input('footer_social_instagram', ''));
        Setting::set('footer_social_twitter', $request->input('footer_social_twitter', ''));
        Setting::set('footer_social_youtube', $request->input('footer_social_youtube', ''));
        Setting::set('footer_social_linkedin', $request->input('footer_social_linkedin', ''));

        $normalize = function ($list) {
            $out = [];
            foreach (is_array($list) ? $list : [] as $r) {
                $url = trim((string) ($r['url'] ?? $r[1] ?? ''));
                if ($url === '') continue;
                $label = trim((string) ($r['label'] ?? $r[0] ?? ''));
                $out[] = ['label' => $label, 'url' => $url];
            }
            return $out;
        };
        Setting::set('footer_links_kurumsal', json_encode($normalize($request->input('footer_links_kurumsal', []))));
        Setting::set('footer_links_yardim', json_encode($normalize($request->input('footer_links_yardim', []))));

        return redirect()
            ->route('admin.footer.edit')
            ->with('success', 'Footer ayarları kaydedildi. Tüm sayfalarda aynı footer görünecektir.');
    }
}
