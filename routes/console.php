<?php

use App\Models\Category;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/** İngilizce Wikipedia yedek arama terimleri (Türkçe’de bulunamazsa). */
$categorySearchTermsEn = [
    6202 => 'Barcode', 6203 => 'Barcode reader', 6208 => 'Barcode printer', 6213 => 'Handheld computer',
    6215 => 'Point of sale terminal', 6217 => 'Card printer', 6220 => 'Weighing scale', 6222 => 'Cash register',
    6225 => 'Printer', 6226 => 'Image scanner', 6228 => 'Computer printer', 6231 => 'Computer hardware',
    6232 => 'Motherboard', 6235 => 'RAM computer memory', 6238 => 'Graphics card', 6240 => 'Hard disk drive',
    6244 => 'Central processing unit', 6248 => 'Computer case', 6252 => 'Computer keyboard', 6255 => 'Computer monitor',
    6258 => 'Computer mouse', 6261 => 'Optical disc drive', 6263 => 'Computer peripheral', 6264 => 'Modem router',
    6266 => 'Loudspeaker', 6268 => 'Headphones', 6270 => 'USB flash drive', 6273 => 'External hard drive',
    6276 => 'USB hub', 6278 => 'Webcam', 6280 => 'Medical device', 6281 => 'Smartphone',
    6283 => 'Access control', 6284 => 'Access control system', 6289 => 'Public address system',
    6293 => 'Power electronics', 6294 => 'Electric battery', 6296 => 'Uninterruptible power supply',
    6299 => 'Security alarm', 6325 => 'Personal computer', 6326 => 'Desktop computer', 6332 => 'Laptop',
    6334 => 'Computer network', 6335 => 'Optical fiber', 6341 => 'Firewall', 6343 => 'IP phone',
    6345 => 'Server rack', 6354 => 'Computer network cable', 6360 => 'Wireless router', 6363 => 'Server computer',
    6369 => 'Network switch', 6374 => 'Backup storage', 6376 => 'Video projector', 6377 => 'Projector screen',
    6380 => 'Video projector', 6382 => 'Laptop accessory', 6383 => 'Laptop charger', 6385 => 'Laptop bag',
    6387 => 'Laptop cooler', 6389 => 'Office supplies', 6390 => 'PC card', 6392 => 'Cable adapter',
];

/** Wikimedia Commons: İngilizce terimle dosya ara, ilk uygun görselin URL’ini döndür (ürün/cihaz görselleri için). */
$getCommonsImageUrl = function (string $searchTerm): ?string {
    $search = Http::timeout(12)->get('https://commons.wikimedia.org/w/api.php', [
        'action' => 'query', 'list' => 'search', 'srsearch' => $searchTerm, 'srnamespace' => 6,
        'srlimit' => 10, 'format' => 'json', 'utf8' => 1,
    ]);
    if (! $search->successful()) {
        return null;
    }
    $data = $search->json();
    $hits = $data['query']['search'] ?? [];
    foreach ($hits as $hit) {
        $title = $hit['title'];
        if (stripos($title, 'File:') !== 0) {
            continue;
        }
        $img = Http::timeout(10)->get('https://commons.wikimedia.org/w/api.php', [
            'action' => 'query', 'titles' => $title, 'prop' => 'imageinfo', 'iiprop' => 'url',
            'iiurlwidth' => 400, 'format' => 'json',
        ]);
        if (! $img->successful()) {
            continue;
        }
        $pages = $img->json()['query']['pages'] ?? [];
        $page = reset($pages);
        $info = $page['imageinfo'][0] ?? null;
        $url = $info['thumburl'] ?? $info['url'] ?? null;
        if ($url && strlen($url) > 10) {
            return $url;
        }
    }
    return null;
};

/** Wikipedia sayfa görseli (Commons’ta yoksa yedek). */
$getWikipediaPageImage = function (string $searchTerm, string $lang = 'en'): ?string {
    $base = $lang === 'tr' ? 'https://tr.wikipedia.org' : 'https://en.wikipedia.org';
    $search = Http::timeout(10)->get($base . '/w/api.php', [
        'action' => 'query', 'list' => 'search', 'srsearch' => $searchTerm, 'srlimit' => 3,
        'format' => 'json', 'utf8' => 1,
    ]);
    if (! $search->successful()) {
        return null;
    }
    $hits = $search->json()['query']['search'] ?? [];
    foreach ($hits as $hit) {
        $img = Http::timeout(8)->get($base . '/w/api.php', [
            'action' => 'query', 'titles' => $hit['title'], 'prop' => 'pageimages', 'pithumbsize' => 400, 'format' => 'json',
        ]);
        if (! $img->successful()) {
            continue;
        }
        $pages = $img->json()['query']['pages'] ?? [];
        $page = reset($pages);
        $url = $page['thumbnail']['source'] ?? null;
        if ($url) {
            return $url;
        }
    }
    return null;
};

/** Kategori ismine göre İngilizce arama terimi (Commons/Wikipedia için). */
$toEnglishSearchTerm = function ($category) use ($categorySearchTermsEn): string {
    if (isset($categorySearchTermsEn[$category->id])) {
        return $categorySearchTermsEn[$category->id];
    }
    return str_replace(['-', '_'], ' ', $category->slug);
};

/** Kategori/alt kategori ismine göre gerçekçi görsel URL: önce Commons, sonra EN Wikipedia, sonra Picsum. */
$findImageUrlForCategory = function ($category) use ($getCommonsImageUrl, $getWikipediaPageImage, $toEnglishSearchTerm): string {
    $enTerm = $toEnglishSearchTerm($category);
    $url = $getCommonsImageUrl($enTerm);
    if ($url) {
        return $url;
    }
    $url = $getWikipediaPageImage($enTerm, 'en');
    if ($url) {
        return $url;
    }
    $name = trim($category->name);
    if ($name !== '' && $name !== $enTerm) {
        $url = $getCommonsImageUrl($name);
        if ($url) {
            return $url;
        }
    }
    return 'https://picsum.photos/seed/' . $category->id . '/400/400';
};

/** Tüm kategorilere ve alt kategorilere isimlerine uygun gerçekçi resimleri internetten indirir. */
Artisan::command('categories:assign-images', function () use ($findImageUrlForCategory) {
    $categories = Category::orderBy('parent_id')->orderBy('name')->get();
    $bar = $this->output->createProgressBar($categories->count());
    $bar->start();
    $updated = 0;
    foreach ($categories as $category) {
        $path = 'categories/' . $category->id . '.jpg';
        $imageUrl = $findImageUrlForCategory($category);
        try {
            $response = Http::timeout(15)->get($imageUrl);
            if ($response->successful() && strlen($response->body()) > 500) {
                Storage::disk('public')->put($path, $response->body());
                $category->update(['image' => $path]);
                $updated++;
            }
        } catch (\Throwable $e) {
            $this->newLine();
            $this->warn("Kategori {$category->id} ({$category->name}): " . $e->getMessage());
        }
        $bar->advance();
    }
    $bar->finish();
    $this->newLine(2);
    $this->info("Tamamlandı. {$updated} kategoriye resim atandı.");
})->purpose('Kategori ve alt kategori isimlerine uygun gerçekçi resimleri internetten indir');

// xml:sync her dakika çağrılır; her feed için bekleme süresi XmlFeed.sync_interval_minutes ile komut içinde uygulanır.
// Sunucuda cron: * * * * * php /path/to/app/artisan schedule:run
Schedule::command('xml:sync')->everyMinute()->withoutOverlapping();

// Loglar büyümesin diye günlük otomatik temizle
Schedule::command('log:prune-custom --days=14 --max-total-mb=200')
    ->dailyAt('03:15')
    ->withoutOverlapping();

// Operasyonel tabloları buda (session/cache/jobs) - veritabanı şişmesini engeller
Schedule::command('data:prune-operational --sessions-days=30 --cache-days=7 --jobs-days=7')
    ->dailyAt('03:35')
    ->withoutOverlapping();
