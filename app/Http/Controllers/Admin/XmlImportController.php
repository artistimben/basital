<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ExchangeRate;
use App\Models\Product;
use App\Models\ProductSpec;
use App\Models\Setting;
use App\Models\XmlFeed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class XmlImportController extends Controller
{
    /**
     * Kayıtlı XML kaynaklarını listele.
     */
    public function index()
    {
        $feeds = XmlFeed::orderByDesc('created_at')->get();
        $recentLogs = collect(); // Eski log sistemi şimdilik devre dışı

        return view('admin.xml-import.index', compact('feeds', 'recentLogs'));
    }

    /**
     * Ürüne eşlenebilecek alanların listesi.
     */
    private function getProductFields(): array
    {
        return [
            'name' => 'Ürün Adı',
            'price' => 'Satış Fiyatı',
            'purchase_price' => 'Alış Fiyatı',
            'currency' => 'Para Birimi',
            'description' => 'Açıklama',
            'stock' => 'Stok Adedi',
            'barcode' => 'Barkod / Seri No',
            'sku' => 'Stok Kodu (SKU)',
            'brand' => 'Marka',
            'main_image' => 'Ana Görsel URL',
            'images' => 'Ek Görseller (Virgül ile ayrılmış)',
            'category' => 'Kategori ağacı (tam yol)',
            'desi' => 'Desi',
            'vat' => 'KDV Oranı (%)',
            'spec' => 'Teknik Özellik Olarak Ekle',
            'skip' => 'Atla / Kullanma',
        ];
    }

    /**
     * Yeni kaynak formu.
     */
    public function create()
    {
        $feed = new XmlFeed();
        $productFields = $this->getProductFields();
        return view('admin.xml-import.form', compact('feed', 'productFields'));
    }

    /**
     * Kaynak düzenleme formu.
     */
    public function edit(XmlFeed $feed)
    {
        $productFields = $this->getProductFields();
        return view('admin.xml-import.form', compact('feed', 'productFields'));
    }

    /**
     * Yeni kaynak kaydet.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'nullable|url',
            'xml_file' => 'nullable|file|max:30720',
        ]);

        $filePath = null;
        if ($request->hasFile('xml_file')) {
            $filePath = $request->file('xml_file')->store('xml_sources');
        }

        $feed = XmlFeed::create([
            'name' => $request->name,
            'url' => $request->url,
            'file_path' => $filePath,
            'category_separator' => $request->input('category_separator', ' > '),
            'primary_key' => $request->input('primary_key', 'sku'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.xml-import.edit', $feed)
            ->with('success', 'Kaynak oluşturuldu. Lütfen etiket ayarlarını yapın.');
    }

    /**
     * Kaynak güncelle.
     */
    public function update(Request $request, XmlFeed $feed)
    {
        $data = $request->only([
            'name',
            'url',
            'product_tag',
            'primary_key',
            'category_separator',
        ]);
        $data['category_parent_id'] = null;
        $data['update_categories_from_xml'] = $request->has('update_categories_from_xml');
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->has('field_mapping')) {
            $data['field_mapping'] = $request->input('field_mapping');
        }

        if ($request->has('category_mapping')) {
            $data['category_mapping'] = $request->input('category_mapping');
        }

        // Opsiyonel: stok eşiği / zamanlayıcı alanları varsa güncelle
        if ($request->has('sync_interval_minutes')) {
            $data['sync_interval_minutes'] = (int) $request->input('sync_interval_minutes');
        }
        if ($request->has('stock_threshold')) {
            $data['stock_threshold'] = (int) $request->input('stock_threshold');
        }

        $feed->update($data);

        if ($request->hasFile('xml_file')) {
            if ($feed->file_path) {
                Storage::delete($feed->file_path);
            }
            $feed->update([
                'file_path' => $request->file('xml_file')->store('xml_sources'),
            ]);
        }

        return back()->with('success', 'Ayarlar kaydedildi.');
    }

    /**
     * XML analizi: ürün etiketi adayları ve örnek alanlar.
     */
    public function analyze(Request $request, XmlFeed $feed)
    {
        $fromUrl = $request->boolean('from_url');
        $content = $this->getXmlContent($feed, $fromUrl);
        if (! $content) {
            return response()->json([
                'error' => 'XML içeriği okunamadı. Önce "URL\'den İndir" ile geçerli XML kaydedin veya "Tara"da "doğrudan URL" seçeneğini işaretleyin.',
                'meta' => [
                    'source' => 'okunamadı',
                    'content_bytes' => 0,
                    'file_on_disk' => $feed->file_path && Storage::exists((string) $feed->file_path),
                    'from_url_requested' => $fromUrl,
                ],
            ], 400);
        }

        $fileExists = $feed->file_path && Storage::exists((string) $feed->file_path);
        $meta = [
            'source' => $fromUrl ? 'canlı_url' : ($fileExists ? 'disk (' . $feed->file_path . ')' : 'canlı_url'),
            'content_bytes' => strlen($content),
            'file_on_disk' => (bool) $fileExists,
            'from_url_requested' => $fromUrl,
        ];

        [$xml, $parseError] = $this->parseXmlString($content);
        if ($parseError !== null) {
            return response()->json(['error' => $parseError, 'meta' => $meta], 400);
        }

        // Etiket adaylarını tara
        $candidates = [];
        $this->scanForCandidates($xml, $candidates);
        arsort($candidates);

        $tag = $request->input('tag') ?: $feed->product_tag;
        if (!$tag && !empty($candidates)) {
            $tag = array_key_first($candidates);
        }

        if (! $tag) {
            return response()->json(['error' => 'Ürün etiketi tespit edilemedi.', 'meta' => $meta], 400);
        }

        $items = $this->findNodesByProductTag($xml, $tag);

        if (empty($items)) {
            $hint = '';
            if ($candidates !== []) {
                $top = array_slice(array_keys($candidates), 0, 10);
                $hint = ' XML’de görülen etiket örnekleri: ' . implode(', ', $top) . '.';
            }

            return response()->json([
                'error' => 'Ürün etiketi bulunamadı.' . $hint,
                'meta' => $meta,
            ], 400);
        }

        $sampleFlat = $this->flattenXml($items[0]);
        $sample = $this->filterSampleForMapping($sampleFlat);

        $revMap = [];
        foreach ($feed->field_mapping ?? [] as $xmlTag => $dbField) {
            if ($dbField !== 'skip') {
                $revMap[$dbField] = $xmlTag;
            }
        }
        $categoryPathPreview = $this->detectCategoryPathFromFlat($sampleFlat, $revMap, $feed);

        return response()->json([
            'tag' => $tag,
            'candidates' => array_slice($candidates, 0, 10),
            'sample' => $sample,
            'count' => count($items),
            'category_path_preview' => $categoryPathPreview,
            'meta' => $meta,
        ]);
    }

    /**
     * Eşleştirme tablosunda gösterilmemesi gereken alanları çıkarır.
     * Ürün teknik özellikleri (TeknikÖzellikler / UrunTeknikÖzellikler) tamamen gizlenir.
     */
    private function filterSampleForMapping(array $flat): array
    {
        $out = [];
        foreach ($flat as $key => $value) {
            $keyNorm = $key;
            // Teknik özellikler bloğu: TeknikÖzellikler veya UrunTeknikÖzellikler geçen tüm alanları atla
            if (stripos($keyNorm, 'TeknikOzellikler') !== false || stripos($keyNorm, 'TeknikÖzellikler') !== false) {
                continue;
            }
            if (stripos($keyNorm, 'UrunTeknikOzellikler') !== false || stripos($keyNorm, 'UrunTeknikÖzellikler') !== false) {
                continue;
            }
            // İndeksli teknik/özellik alt listeleri (Ozellikler.\d+, TeknikOzellik.\d+ vb.)
            if (preg_match('/[OoÖö]zellik(ler)?\.\d+/u', $keyNorm) && preg_match('/[Tt]eknik/u', $keyNorm)) {
                continue;
            }
            $out[$key] = $this->formatSampleValueForDisplay($key, $value);
        }
        return $out;
    }

    /**
     * Örnek değeri etiket tablosunda göstermek için biçimler.
     * "28.500000" → "28.50" (fiyat/sayı alanları 2 ondalık).
     */
    private function formatSampleValueForDisplay(string $key, $value): string
    {
        if (!is_string($value)) {
            return (string) $value;
        }
        $keyLower = mb_strtolower($key, 'UTF-8');
        $isPriceLike = preg_match('/fiyat|price|tutar|cost|birim|currency|doviz|kur|desi|kdv|vat|margin/i', $keyLower);
        if (!$isPriceLike && !preg_match('/^-?\d+[.,]\d+$/u', trim($value))) {
            return $value;
        }
        $parsed = $this->parsePriceFromXml($value);
        if ($parsed == 0.0 && trim($value) !== '' && trim($value) !== '0' && trim($value) !== '0.00') {
            return $value;
        }
        return number_format($parsed, 2, ',', '');
    }

    /**
     * Varsayılan XML namespace olsa bile tüm düğümleri tarar (SimpleXML children() boş kalmasın).
     */
    private function scanForCandidates(\SimpleXMLElement $xml, array &$candidates): void
    {
        try {
            $dom = dom_import_simplexml($xml);
        } catch (\Throwable) {
            return;
        }
        $xp = new \DOMXPath($dom->ownerDocument);
        $nodes = $xp->query('//*');
        if ($nodes === false) {
            return;
        }
        foreach ($nodes as $node) {
            if ($node->nodeType !== XML_ELEMENT_NODE) {
                continue;
            }
            $hasElementChild = false;
            foreach ($node->childNodes as $ch) {
                if ($ch->nodeType === XML_ELEMENT_NODE) {
                    $hasElementChild = true;
                    break;
                }
            }
            if (! $hasElementChild) {
                continue;
            }
            $name = $node->localName;
            $candidates[$name] = ($candidates[$name] ?? 0) + 1;
        }
    }

    /**
     * Ürün kapsayıcı etiketiyle düğümleri bulur (namespace ve büyük/küçük harf toleranslı).
     *
     * @return array<int, \SimpleXMLElement>
     */
    private function findNodesByProductTag(\SimpleXMLElement $xml, string $tag): array
    {
        $tag = trim($tag);
        if ($tag === '') {
            return [];
        }

        $literal = str_replace("'", "''", $tag);

        $items = $xml->xpath("//*[local-name()='{$literal}']");
        if ($items !== false && $items !== []) {
            return $items;
        }

        if (preg_match('/^[a-zA-Z_][a-zA-Z0-9_\-]*$/', $tag)) {
            $items = @$xml->xpath("//{$tag}");
            if ($items !== false && $items !== []) {
                return $items;
            }
        }

        $all = $xml->xpath('//*');
        if ($all === false || $all === []) {
            return [];
        }

        $tagLower = mb_strtolower($tag, 'UTF-8');
        $found = [];
        foreach ($all as $el) {
            try {
                $dom = dom_import_simplexml($el);
            } catch (\Throwable) {
                continue;
            }
            $local = $dom->localName;
            if (mb_strtolower($local, 'UTF-8') === $tagLower) {
                $found[] = $el;
            }
        }

        return $found;
    }

    /**
     * XML içindeki benzersiz kategori listesini döndür.
     */
    public function getCategories(Request $request, XmlFeed $feed)
    {
        $content = $this->getXmlContent($feed);
        if (!$content) {
            return response()->json(['error' => 'XML okunamadı.'], 400);
        }

        [$xml, $parseError] = $this->parseXmlString($content);
        if ($parseError !== null) {
            return response()->json(['error' => $parseError], 400);
        }

        $tag = $request->input('tag') ?: $feed->product_tag;
        $items = $this->findNodesByProductTag($xml, (string) $tag);

        $mapping = $feed->field_mapping ?? [];
        $categoryKey = array_search('category', $mapping, true);
        if ($categoryKey === false || $categoryKey === null) {
            return response()->json(['error' => 'Kategori alanı henüz eşleştirilmemiş.'], 400);
        }

        $categories = [];
        foreach ($items as $item) {
            $flat = $this->flattenXml($item);
            if (!empty($flat[$categoryKey])) {
                $name = $flat[$categoryKey];
                $categories[$name] = ($categories[$name] ?? 0) + 1;
            }
        }

        ksort($categories);

        return response()->json([
            'categories' => $categories,
            'site_categories' => Category::select('id', 'name')->orderBy('name')->get(),
        ]);
    }

    /**
     * XML öğesini düz anahtar-değer dizisine çevirir.
     * Aynı isimde birden fazla çocuk varsa (örn. Kategori) indeks eklenir: Kategori.0.Ad, Kategori.1.Ad
     */
    private function flattenXml($element, string $prefix = ''): array
    {
        $result = [];
        $namespaces = $element->getNamespaces(true);
        $namespaces[''] = '';
        // Önce varsayılan (boş) namespace'i kullan ki Kategoriler.AnaKategoriAd gibi anahtarlar kaybolmasın
        $order = array_key_exists('', $namespaces) ? ['' => $namespaces[''], ...array_filter($namespaces, fn ($_, $p) => $p !== '', ARRAY_FILTER_USE_BOTH)] : $namespaces;

        foreach ($order as $nsPrefix => $nsUri) {
            $children = [];
            foreach ($element->children($nsUri) as $key => $child) {
                $children[] = ['key' => $key, 'child' => $child];
            }
            if (count($children) === 0) {
                continue;
            }
            $byName = [];
            foreach ($children as $item) {
                $k = $item['key'];
                if (!isset($byName[$k])) {
                    $byName[$k] = [];
                }
                $byName[$k][] = $item['child'];
            }

            foreach ($byName as $key => $siblings) {
                $nodeName = $nsPrefix !== '' && $nsPrefix !== null ? "{$nsPrefix}:{$key}" : $key;
                foreach ($siblings as $index => $child) {
                    $suffix = (count($siblings) > 1) ? ".{$index}" : '';
                    $fullKey = $prefix ? "{$prefix}.{$nodeName}{$suffix}" : $nodeName . $suffix;

                    if ($child->children($nsUri)->count() === 0 && count($child->getNamespaces(true)) <= 1) {
                        $result[$fullKey] = (string) $child;
                    } else {
                        $childFlat = $this->flattenXml($child, $fullKey);
                        $result = array_merge($result, $childFlat);
                    }
                }
            }

            foreach ($element->attributes($nsUri) as $key => $val) {
                $attrName = $nsPrefix !== '' && $nsPrefix !== null ? "{$nsPrefix}:{$key}" : $key;
                $attrKey = $prefix ? "{$prefix}@{$attrName}" : "@{$attrName}";
                $result[$attrKey] = (string) $val;
            }
        }

        return $result;
    }

    /**
     * Aktarımı başlat: sadece toplam ürün sayısını döner.
     */
    public function startImport(XmlFeed $feed)
    {
        try {
            $content = $this->getXmlContent($feed);
            if (!$content) {
                return response()->json(['error' => 'XML okunamadı. Önce "İndir" ile dosyayı indirin veya URL\'yi kontrol edin.'], 400);
            }

            [$xml, $parseError] = $this->parseXmlString($content);
            if ($parseError !== null) {
                return response()->json(['error' => $parseError], 400);
            }

            $tag = $feed->product_tag;
            if (!$tag) {
                return response()->json(['error' => 'Ürün etiketi henüz seçilmemiş.'], 400);
            }

            $mapping = $feed->field_mapping ?? [];
            $primaryField = $feed->primary_key ?? 'sku';
            if (!in_array($primaryField, $mapping, true)) {
                $productFields = $this->getProductFields();
                $label = $productFields[$primaryField] ?? $primaryField;

                return response()->json([
                    'error' => "Dikkat: '{$label}' (Benzersiz Anahtar) alanı henüz eşleştirilmemiş. 'Etiket Ayarları' sekmesine giderek 'Kod' veya 'ID' gibi bir alanı '{$label}' olarak seçmelisiniz.",
                ], 400);
            }

            $items = $this->findNodesByProductTag($xml, (string) $tag);
            $total = count($items);

            $payload = [
                'status' => 'started',
                'total' => $total,
            ];

            if ($total === 0) {
                $payload['warning'] = 'XML içinde bu kaynak için hiç ürün düğümü bulunamadı. "Etiket Ayarları"ndaki ürün kapsayıcı etiketini (ör. XMLUrunView) veya önce "URL\'den İndir" ile dosyanın güncel olduğundan emin olun.';
            }

            return response()->json($payload);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Başlatma hatası: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Parça parça ürünleri işleyen endpoint.
     */
    public function processChunk(Request $request, XmlFeed $feed)
    {
        try {
            $offset = (int) ($request->input('offset', 0));
            $limit = 100;

            // İlk parçada güncel TCMB kurlarını çek (1 saatte bir; ağ gecikmesini azaltır)
            if ($offset === 0) {
                $tcmbCacheKey = 'xml_import_tcmb_sync';
                if (Cache::store('file')->get($tcmbCacheKey) === null) {
                    ExchangeRate::syncFromTcmb();
                    Cache::store('file')->put($tcmbCacheKey, true, 3600);
                }
            }

            // Büyük XML (5MB+) database cache'de max_allowed_packet hatası verir; file store kullan
            $cacheKey = 'xml_import_content_' . $feed->id;
            $fileCache = Cache::store('file');
            $content = $fileCache->get($cacheKey);
            if ($content === null) {
                $content = $this->getXmlContent($feed);
                if (! $content) {
                    return response()->json(['error' => 'XML okunamadı.'], 400);
                }
                $fileCache->put($cacheKey, $content, 900);
            }

            [$xml, $parseError] = $this->parseXmlString($content);
            if ($parseError !== null) {
                return response()->json(['error' => $parseError], 400);
            }

            $tag = $feed->product_tag;
            $items = $this->findNodesByProductTag($xml, (string) $tag);
            $chunk = array_slice($items, $offset, $limit);
            $mapping = $feed->field_mapping ?? [];
            $primaryKeyField = $feed->primary_key ?? 'sku';

            $revMap = [];
            foreach ($mapping as $xtag => $dfield) {
                if ($dfield !== 'skip') {
                    $revMap[$dfield] = $xtag;
                }
            }

            $updateCategoriesFromXml = $feed->update_categories_from_xml ?? true;
            $categoryPathCache = [];
            $exchangeRates = ExchangeRate::all()->keyBy('currency_code');
            $categoryMarginCache = [];

            $prepared = [];
            $skippedNoPk = 0;
            foreach ($chunk as $item) {
                $flat = $this->flattenXml($item);
                $xmlKey = $revMap[$primaryKeyField] ?? null;
                $pkValue = $xmlKey ? ($flat[$xmlKey] ?? null) : null;
                if (! $pkValue || trim((string) $pkValue) === '') {
                    $skippedNoPk++;

                    continue;
                }
                $prepared[] = ['flat' => $flat, 'pkValue' => $pkValue];
            }

            $pkValues = array_column($prepared, 'pkValue');
            $existingByPk = $pkValues !== []
                ? Product::whereIn($primaryKeyField, $pkValues)->get()->keyBy($primaryKeyField)
                : collect();

            $inserted = 0;
            $updated = 0;
            $chunkProductIds = $existingByPk->pluck('id')->filter()->values()->all();
            $specsToInsert = [];
            $now = now();

            foreach ($prepared as $p) {
                $flat = $p['flat'];
                $pkValue = $p['pkValue'];

                $pData = [];
                foreach ($revMap as $dbField => $xmlTag) {
                    $val = $this->resolveMappedValueFromFlat($flat, (string) $xmlTag, (string) $dbField);
                    if ($val === null) {
                        continue;
                    }
                    if (in_array($dbField, ['price', 'purchase_price', 'desi'], true)) {
                        $val = $this->parsePriceFromXml((string) $val);
                    }
                    if (in_array($dbField, ['stock', 'vat'], true)) {
                        $val = (int) $val;
                    }
                    $pData[$dbField] = $val;
                }

                $xmlCatName = $this->detectCategoryPathFromFlat($flat, $revMap, $feed);
                $categoryId = null;
                if ($xmlCatName) {
                    if (! isset($categoryPathCache[$xmlCatName])) {
                        $categoryPathCache[$xmlCatName] = $updateCategoriesFromXml
                            ? $this->getOrCreateCategoryPath($xmlCatName, $feed->category_separator, null)
                            : $this->getExistingCategoryPath($xmlCatName, $feed->category_separator, null);
                    }
                    $categoryId = $categoryPathCache[$xmlCatName];
                }

                $stock = (int) ($pData['stock'] ?? 0);
                $threshold = (int) ($feed->stock_threshold ?? 0);
                $isActive = $stock > $threshold;
                $maxPrice = 999_999_999.99;
                $purchasePrice = min($maxPrice, max(0, (float) ($pData['purchase_price'] ?? 0)));
                $vat = (int) ($pData['vat'] ?? 0);
                $currencyRaw = trim((string) ($pData['currency'] ?? 'TRY'));
                $currency = $this->normalizeCurrencyFromXml($currencyRaw);
                $sellingPrice = $this->calculateSellingPriceCached($purchasePrice, $vat, $currency, $categoryId, $exchangeRates, $categoryMarginCache);

                $finalData = [
                    'xml_feed_id' => $feed->id,
                    'category_id' => $categoryId,
                    'name' => $pData['name'] ?? 'Adsız Ürün',
                    'description' => $pData['description'] ?? '',
                    'brand' => $pData['brand'] ?? '',
                    'price' => min($maxPrice, max(0, $sellingPrice)),
                    'purchase_price' => $purchasePrice,
                    'purchase_currency' => $currency,
                    'currency' => 'TRY',
                    'stock' => $stock,
                    'desi' => $pData['desi'] ?? 0,
                    'vat' => $vat,
                    'barcode' => $pData['barcode'] ?? ($primaryKeyField === 'barcode' ? $pkValue : null),
                    'sku' => $pData['sku'] ?? $pkValue,
                    'image' => $this->normalizeProductImage($pData['main_image'] ?? null),
                    'additional_images' => $this->normalizeAdditionalImages($pData['images'] ?? null, $pData['main_image'] ?? null),
                    'is_active' => $isActive,
                ];

                $product = $existingByPk->get($pkValue);
                if ($product) {
                    if (! $updateCategoriesFromXml) {
                        unset($finalData['category_id']);
                    }
                    $product->update($finalData);
                    $updated++;
                } else {
                    $finalData['slug'] = Str::slug($finalData['name']) . '-' . time() . '-' . rand(100, 999);
                    $product = Product::create($finalData);
                    $inserted++;
                    $chunkProductIds[] = $product->id;
                }

                $specs = $this->extractSpecsFromFlat($flat);
                if (empty($specs) && ! empty(trim((string) ($finalData['description'] ?? '')))) {
                    $specs = $this->extractSpecsFromDescriptionHtml((string) $finalData['description']);
                }
                if (! empty($specs)) {
                    foreach ($specs as $s) {
                        $specsToInsert[] = [
                            'product_id' => $product->id,
                            'spec_name' => $s['spec_name'],
                            'spec_value' => $s['spec_value'],
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }
            }

            if ($chunkProductIds !== []) {
                ProductSpec::whereIn('product_id', $chunkProductIds)->delete();
                if ($specsToInsert !== []) {
                    ProductSpec::insert($specsToInsert);
                }
            }

            $finished = ($offset + count($chunk)) >= count($items);
            if ($finished) {
                Cache::store('file')->forget($cacheKey);
                $feed->update(['last_import_at' => now()]);
            }

            return response()->json([
                'current' => $offset + count($chunk),
                'inserted' => $inserted,
                'updated' => $updated,
                'skipped_no_pk' => $skippedNoPk,
                'finished' => $finished,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Aktarım hatası: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Ana görsel alanı: sadece gerçek resim URL/path ise döndür, yoksa null (ürün adı vb. kaydedilmesin).
     */
    private function normalizeProductImage($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        $v = trim((string) $value);
        if ($v === '') {
            return null;
        }
        return Product::looksLikeImageUrl($v) ? $v : null;
    }

    /**
     * Ek görselleri normalize eder (virgül / satır / noktalı virgül / pipe ayracı toleranslı).
     *
     * @return array<int, string>
     */
    private function normalizeAdditionalImages($value, $mainImage = null): array
    {
        if ($value === null || trim((string) $value) === '') {
            return [];
        }

        $raw = trim((string) $value);
        $parts = preg_split('/[\r\n,;|]+/', $raw) ?: [];
        $main = $this->normalizeProductImage($mainImage);
        $out = [];

        foreach ($parts as $part) {
            $img = $this->normalizeProductImage($part);
            if (! $img) {
                continue;
            }
            if ($main && $img === $main) {
                continue;
            }
            $out[] = $img;
        }

        return array_values(array_unique($out));
    }

    /**
     * XML mapping değerini flat diziden çözer.
     * Özellikle "images" alanında tekrar eden indeksli anahtarları da destekler:
     * urunResimleri.UrunResimler.Resim -> urunResimleri.UrunResimler.0.Resim, .1.Resim ...
     */
    private function resolveMappedValueFromFlat(array $flat, string $xmlTag, string $dbField)
    {
        if (array_key_exists($xmlTag, $flat)) {
            return $flat[$xmlTag];
        }

        if ($dbField !== 'images') {
            return null;
        }

        $xmlTag = trim($xmlTag);
        if ($xmlTag === '') {
            return null;
        }

        $parts = explode('.', $xmlTag);
        $leaf = array_pop($parts);
        if (! $leaf) {
            return null;
        }
        $prefix = implode('.', $parts);
        $matched = [];

        foreach ($flat as $key => $val) {
            if (! is_string($key)) {
                continue;
            }
            if ($prefix !== '' && ! str_starts_with($key, $prefix . '.')) {
                continue;
            }
            if (! str_ends_with($key, '.' . $leaf)) {
                continue;
            }
            $v = trim((string) $val);
            if ($v !== '') {
                $matched[] = $v;
            }
        }

        if ($matched === []) {
            return null;
        }

        return implode(',', array_values(array_unique($matched)));
    }

    /**
     * XML flatten dizisinden sadece TeknikÖzellikler / UrunTeknikÖzellikler altındaki etiketleri
     * ürün özelliği olarak çıkarır (Ad/Deger, Isim/Value vb. çiftleri).
     * Örn: TeknikOzellikler.Ozellik.0.Ad, TeknikOzellikler.Ozellik.0.Deger -> spec_name, spec_value.
     */
    private function extractSpecsFromFlat(array $flat): array
    {
        $specKeyPattern = '/Teknik[Oö]zellikler|UrunTeknik[Oö]zellikler/ui';
        $nameSuffixes = ['Ad', 'Isim', 'Name', 'OzellikAd', 'Key', 'Label', 'Baslik'];
        $valueSuffixes = ['Deger', 'Value', 'Val', 'Valeur', 'Content'];
        $specs = [];
        $seen = [];

        foreach ($flat as $key => $value) {
            if (! is_string($value) || trim($value) === '') {
                continue;
            }
            if (! preg_match($specKeyPattern, $key)) {
                continue;
            }
            $value = trim($value);
            if (strlen($value) > 500) {
                continue;
            }
            foreach ($nameSuffixes as $nameSuf) {
                if (str_ends_with($key, '.' . $nameSuf)) {
                    $base = substr($key, 0, -strlen('.' . $nameSuf));
                    if (isset($seen[$base])) {
                        continue;
                    }
                    $specName = $value;
                    $specValue = null;
                    foreach ($valueSuffixes as $valSuf) {
                        $valueKey = $base . '.' . $valSuf;
                        if (isset($flat[$valueKey]) && is_scalar($flat[$valueKey])) {
                            $specValue = trim((string) $flat[$valueKey]);
                            break;
                        }
                    }
                    if ($specValue !== null && $specValue !== '' && $specName !== '') {
                        $seen[$base] = true;
                        $specs[] = ['spec_name' => $specName, 'spec_value' => $specValue];
                    }
                    break;
                }
            }
        }

        foreach ($flat as $key => $value) {
            if (! is_string($value) || trim($value) === '') {
                continue;
            }
            if (! preg_match($specKeyPattern, $key)) {
                continue;
            }
            if (strlen($value) > 300) {
                continue;
            }
            if (preg_match('/^(.*)\.(\d+)$/u', $key, $m)) {
                if (str_contains($value, ':')) {
                    [$n, $v] = array_map('trim', explode(':', $value, 2));
                    if ($n !== '' && $v !== '') {
                        $specs[] = ['spec_name' => $n, 'spec_value' => $v];
                    }
                }
            }
        }

        $byName = [];
        foreach ($specs as $s) {
            $byName[$s['spec_name']] = $s;
        }

        return array_values($byName);
    }

    /**
     * Ürün açıklamasındaki HTML tablolardan teknik özellik çiftlerini çıkarır (td-td satırları).
     * XML'de TeknikÖzellikler node'u yoksa veya boşsa, açıklamadaki tablo fallback olarak kullanılır.
     */
    private function extractSpecsFromDescriptionHtml(string $html): array
    {
        $html = trim($html);
        if ($html === '' || strlen($html) > 500000) {
            return [];
        }
        if (stripos($html, '<table') === false || stripos($html, '<td') === false) {
            return [];
        }

        $specs = [];
        $prev = libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        @$dom->loadHTML('<?xml encoding="UTF-8"><body>' . $html . '</body>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_use_internal_errors($prev);

        $rows = $dom->getElementsByTagName('tr');
        foreach ($rows as $tr) {
            $cells = $tr->getElementsByTagName('td');
            if ($cells->length < 2) {
                continue;
            }
            $name = trim((string) preg_replace('/\s+/u', ' ', $cells->item(0)->textContent));
            $value = trim((string) preg_replace('/\s+/u', ' ', $cells->item(1)->textContent));
            if ($name !== '' && $value !== '' && strlen($name) <= 255 && strlen($value) <= 500) {
                $specs[] = ['spec_name' => $name, 'spec_value' => $value];
            }
        }

        return $specs;
    }

    /**
     * Kategori yolunu oluşturur veya bulur. İlk kademenin üstü $rootParentId ise onun altına eklenir.
     */
    private function getOrCreateCategoryPath(string $path, string $separator, ?int $rootParentId = null): ?int
    {
        $path = trim($path);
        if ($path === '' || $this->looksLikeHtml($path)) {
            return null;
        }

        // Ayırıcı boş veya yanlış girilmişse otomatik algılamaya çalış
        $candidates = [];
        if ($separator !== '') {
            $candidates[] = $separator;
        }
        $candidates = array_merge($candidates, [' > ', '>', ' / ', '/', '|', '»']);

        $chosenSep = null;
        foreach ($candidates as $sep) {
            if ($sep === '') {
                continue;
            }
            if (str_contains($path, $sep)) {
                $chosenSep = $sep;
                break;
            }
        }

        if ($chosenSep === null) {
            $parts = [$path];
        } else {
            $escaped = preg_quote($chosenSep, '/');
            $parts = preg_split('/\s*' . $escaped . '\s*/u', $path);
        }

        // Ana kategori seçildiyse tüm zincir onun altına eklenir
        $parentId = $rootParentId;
        $lastCat = null;

        foreach ($parts as $part) {
            $part = trim(strip_tags($part));
            $part = trim($part);
            if ($part === '' || $this->looksLikeHtml($part)) {
                continue;
            }

            $cat = Category::where('name', $part)
                ->where('parent_id', $parentId)
                ->first();

            if (!$cat) {
                $slugBase = Str::slug($part);
                $slug = $slugBase;
                $n = 0;
                while (Category::where('slug', $slug)->exists()) {
                    $slug = $slugBase . '-' . (++$n);
                }
                $cat = Category::create([
                    'name' => $part,
                    'slug' => $slug,
                    'parent_id' => $parentId,
                ]);
            }

            $parentId = $cat->id;
            $lastCat = $cat;
        }

        return $lastCat ? $lastCat->id : null;
    }

    /**
     * Kategori yolunu sadece mevcut kategorilerde arar; yoksa oluşturmaz (kullanıcı sıralaması korunur).
     */
    private function getExistingCategoryPath(string $path, string $separator, ?int $rootParentId = null): ?int
    {
        $path = trim($path);
        if ($path === '' || $this->looksLikeHtml($path)) {
            return null;
        }
        $candidates = [];
        if ($separator !== '') {
            $candidates[] = $separator;
        }
        $candidates = array_merge($candidates, [' > ', '>', ' / ', '/', '|', '»']);
        $chosenSep = null;
        foreach ($candidates as $sep) {
            if ($sep === '') {
                continue;
            }
            if (str_contains($path, $sep)) {
                $chosenSep = $sep;
                break;
            }
        }
        if ($chosenSep === null) {
            $parts = [$path];
        } else {
            $escaped = preg_quote($chosenSep, '/');
            $parts = preg_split('/\s*' . $escaped . '\s*/u', $path);
        }
        $parentId = $rootParentId;
        $lastCat = null;
        foreach ($parts as $part) {
            $part = trim(strip_tags($part));
            $part = trim($part);
            if ($part === '' || $this->looksLikeHtml($part)) {
                continue;
            }
            $cat = Category::where('name', $part)->where('parent_id', $parentId)->first();
            if (! $cat) {
                return null;
            }
            $parentId = $cat->id;
            $lastCat = $cat;
        }
        return $lastCat ? $lastCat->id : null;
    }

    /**
     * XML'den gelen fiyat metnini sayıya çevirir.
     * "15.00" (ABD) → 15.0  |  "1.796,50" (Avrupa) → 1796.50  |  "15" → 15
     */
    private function parsePriceFromXml(string $value): float
    {
        $value = trim($value);
        if ($value === '') {
            return 0.0;
        }
        if (str_contains($value, ',')) {
            $value = str_replace('.', '', $value);
            $value = str_replace(',', '.', $value);
        }
        return (float) $value;
    }

    /**
     * XML'den gelen para birimi metnini (Dolar, USD, Doviz vb.) sistem koduna çevirir.
     */
    private function normalizeCurrencyFromXml(string $value): string
    {
        $v = strtoupper(trim($value));
        if ($v === '' || $v === 'TRY' || $v === 'TL' || $v === 'TLR') {
            return 'TRY';
        }
        if ($v === 'USD' || $v === 'US' || $v === 'DOLAR' || $v === 'DOLLAR' || preg_match('/DOLAR|DOLLAR|DOVIZ|\$/', $v)) {
            return 'USD';
        }
        if ($v === 'EUR' || $v === 'EURO' || $v === 'AVRO' || preg_match('/EURO|AVRO|€/', $v)) {
            return 'EUR';
        }
        return 'TRY';
    }

    /**
     * Alış fiyatı + KDV + döviz kuru (gerekirse) + kar marjı ile satış fiyatını hesaplar (önbellekli; import hızı için).
     */
    private function calculateSellingPriceCached(float $purchasePrice, int $vat, string $currency, ?int $categoryId, $exchangeRates, array &$categoryMarginCache): float
    {
        if ($purchasePrice <= 0) {
            return 0.0;
        }
        $purchaseTl = $purchasePrice;
        $currencyNorm = strtoupper(trim($currency ?: 'TRY'));
        if ($currencyNorm !== 'TRY' && $currencyNorm !== 'TL' && $currencyNorm !== '') {
            $rateRow = $exchangeRates->get($currencyNorm);
            if ($rateRow && $rateRow->rate > 0) {
                $rate = (float) $rateRow->rate;
                if ($rate > 500) {
                    $rate = $rate / 100;
                }
                $purchaseTl = $purchasePrice * $rate;
            }
        }
        $withVat = $purchaseTl * (1 + (float) $vat / 100);
        $marginPercent = 0.0;
        if ($categoryId) {
            if (! isset($categoryMarginCache[$categoryId])) {
                $cat = Category::find($categoryId);
                $categoryMarginCache[$categoryId] = ($cat && $cat->margin_percent !== null && $cat->margin_percent !== '') ? (float) $cat->margin_percent : 0.0;
            }
            $marginPercent = $categoryMarginCache[$categoryId];
        }
        if ($marginPercent <= 0) {
            $marginPercent = (float) Setting::get('product_margin_percent', 0);
        }
        return round($withVat * (1 + $marginPercent / 100), 2);
    }

    /**
     * Alış fiyatı + KDV + döviz kuru (gerekirse) + kar marjı ile satış fiyatını hesaplar.
     * Formül: (alış_fiyatı × döviz_kuru) × (1 + KDV/100) × (1 + kar_marjı/100) = satış fiyatı (TL)
     */
    private function calculateSellingPrice(float $purchasePrice, int $vat, string $currency, ?int $categoryId): float
    {
        $rates = ExchangeRate::all()->keyBy('currency_code');
        $cache = [];
        return $this->calculateSellingPriceCached($purchasePrice, $vat, $currency, $categoryId, $rates, $cache);
    }

    /** Kategori olarak asla kullanılmayacak alan adları (ürün adı, açıklama, fiyat vb.) */
    private const CATEGORY_EXCLUDE_KEYS = [
        'ad', 'name', 'title', 'aciklama', 'description', 'fiyat', 'price', 'tutar',
        'kod', 'code', 'id', 'sku', 'barkod', 'barcode', 'stok', 'stock', 'resim', 'image',
        'marka', 'brand', 'birim', 'currency', 'kdv', 'vat', 'desi', 'ozellik', 'spec',
    ];

    /**
     * XML'den gelen düzleştirilmiş dizi içinden kategori yolunu akıllı tespit eder.
     * 1) Tek alanda tam yol (Elektronik > Barkod > El Tipi)
     * 2) Numaralı/çoklu alanlardan yol (Kategori.0.Ad, Kategori.1.Ad veya Kategori1, Kategori2)
     * 3) İsimle kategoriye benzeyen ve ayırıcı içeren alan
     */
    private function detectCategoryPathFromFlat(array $flat, array $revMap, XmlFeed $feed): ?string
    {
        $separators = $this->getCategorySeparators($feed);
        $nameTag = $revMap['name'] ?? null;

        // 1) Explicit mapping: Kullanıcı "Kategori ağacı (tam yol)" ile etiket seçtiyse
        if (isset($revMap['category'])) {
            $tag = $revMap['category'];
            if (isset($flat[$tag]) && is_string($flat[$tag])) {
                $val = trim($flat[$tag]);
                if ($val !== '' && !$this->looksLikeHtml($val)) {
                    // Tam yol (ayırıcı var) ise doğrudan kullan
                    $hasSep = false;
                    foreach ($separators as $s) {
                        if ($s !== '' && str_contains($val, $s)) {
                            $hasSep = true;
                            break;
                        }
                    }
                    if ($hasSep) {
                        return $this->normalizeCategoryPath($val, $separators);
                    }
                    // Tek alan seçilmişse (örn. AnaGrup_Ad) önce tam yol dene: AnaGrup_Ad + AltGrup_Ad + Kategori
                    $pathFromKategoriler = $this->buildCategoryPathFromKategorilerStructure($flat, $nameTag);
                    if ($pathFromKategoriler !== null && str_contains($pathFromKategoriler, ' > ')) {
                        return $pathFromKategoriler;
                    }
                    $pathFromIndexed = $this->buildCategoryPathFromIndexedKeys($flat, $nameTag);
                    if ($pathFromIndexed !== null && str_contains($pathFromIndexed, ' > ')) {
                        return $pathFromIndexed;
                    }
                    // Tam yol bulunamazsa sadece seçilen alanı tek kademe kullan
                    return $this->normalizeCategoryPath($val, $separators);
                }
            }
        }

        // 2) Güneş vb. XML: Kategoriler içinde AnaKategoriAd, AltKategoriAd, Kategori (en alt)
        $pathKategoriler = $this->buildCategoryPathFromKategorilerStructure($flat, $nameTag);
        if ($pathKategoriler !== null && str_contains($pathKategoriler, ' > ')) {
            return $pathKategoriler;
        }

        // 3) İndeksli alanlardan tam yol (Kategori.0.Ad, .1.Ad vb.)
        $pathFromIndexed = $this->buildCategoryPathFromIndexedKeys($flat, $nameTag);
        if ($pathFromIndexed !== null && $pathFromIndexed !== '' && !$this->looksLikeHtml($pathFromIndexed)) {
            return $pathFromIndexed;
        }

        // 4) İç içe yapıdan yol (Kategoriler.Kategori.Ad, Kategoriler.Kategori.AltKategori.Ad vb.)
        $pathFromNested = $this->buildCategoryPathFromNestedKeys($flat, $nameTag);
        if ($pathFromNested !== null && str_contains($pathFromNested, ' > ')) {
            return $pathFromNested;
        }

        // 5) İsimlendirilmiş seviye alanlarından yol (AnaKategori, AltKategori, UstKategori, Kategori1/2/3 vb.)
        $pathFromLevels = $this->buildCategoryPathFromNamedLevels($flat, $nameTag);
        if ($pathFromLevels !== null && str_contains($pathFromLevels, ' > ')) {
            return $pathFromLevels;
        }

        // 6) Tek alanda ayırıcı içeren değer; önce ismi kategoriye benzeyenleri tercih et
        $bestSingle = null;
        $bestScore = -1;

        foreach ($flat as $key => $value) {
            if (!is_string($value)) {
                continue;
            }
            $val = trim($value);
            if ($val === '' || strlen($val) > 500) {
                continue;
            }
            if ($nameTag !== null && $key === $nameTag) {
                continue;
            }
            if ($this->isExcludedKey($key)) {
                continue;
            }

            if ($this->looksLikeHtml($val)) {
                continue;
            }
            $hasSep = false;
            foreach ($separators as $sep) {
                if ($sep !== '' && str_contains($val, $sep)) {
                    $hasSep = true;
                    break;
                }
            }
            if (!$hasSep) {
                continue;
            }

            $score = 0;
            $keyLower = mb_strtolower($key, 'UTF-8');
            if (preg_match('/kategori|category|kat\.|kategoriler|grup|group/i', $keyLower)) {
                $score += 10;
            }
            if (substr_count($val, ' > ') >= 1 || substr_count($val, '>') >= 1) {
                $score += 5;
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestSingle = $val;
            }
        }

        if ($bestSingle !== null && !$this->looksLikeHtml($bestSingle)) {
            return $this->normalizeCategoryPath($bestSingle, $separators);
        }

        return null;
    }

    /** HTML/XML etiketleri içeren metni kategori olarak kullanma */
    private function looksLikeHtml(string $value): bool
    {
        $v = trim($value);
        if ($v === '') {
            return true;
        }
        if (preg_match('/<[a-zA-Z][^>]*>|<\/[a-zA-Z]/', $v)) {
            return true;
        }
        if (preg_match('/^<[a-zA-Z\s=%"]+$/', $v)) {
            return true;
        }
        return false;
    }

    private function getCategorySeparators(XmlFeed $feed): array
    {
        $s = [];
        if (!empty($feed->category_separator)) {
            $s[] = $feed->category_separator;
        }
        return array_merge($s, [' > ', ' / ', '>', '/', '|', '»', ' - ']);
    }

    private function normalizeCategoryPath(string $path, array $separators): string
    {
        $path = trim($path);
        foreach ($separators as $sep) {
            if ($sep !== '' && str_contains($path, $sep)) {
                $esc = preg_quote($sep, '/');
                $parts = preg_split('/\s*' . $esc . '\s*/u', $path);
                $parts = array_map('trim', array_filter($parts));
                return implode(' > ', $parts);
            }
        }
        return $path;
    }

    /**
     * XML'deki <Kategoriler><AnaKategoriAd>..<AltKategoriAd>..<Kategori>..</Kategoriler> yapısından
     * tam kategori yolunu oluşturur. Önce tam etiket adı, sonra "içerir" eşleşmesi ile dene.
     */
    private function buildCategoryPathFromKategorilerStructure(array $flat, ?string $nameTag): ?string
    {
        $level0 = null;
        $level1 = null;
        $level2 = null;

        foreach ($flat as $key => $value) {
            if (!is_string($value)) {
                continue;
            }
            $val = trim($value);
            if ($val === '' || strlen($val) > 200 || $this->looksLikeHtml($val)) {
                continue;
            }
            if ($nameTag !== null && $key === $nameTag) {
                continue;
            }
            $keyNorm = preg_replace('/^[a-zA-Z0-9_]+:/u', '', $key);
            $segments = explode('.', $keyNorm);
            $lastSegment = trim((string) end($segments));
            $lastSegment = preg_replace('/^[a-zA-Z0-9_]+:/u', '', $lastSegment);
            $lastLower = mb_strtolower($lastSegment, 'UTF-8');
            $keyLower = mb_strtolower($keyNorm, 'UTF-8');

            // ID alanlarını atla (AnaKategoriId, AltKategoriId, AnaGrup_Kod vb.)
            if (preg_match('/id$|_kod$/u', $lastLower) && strlen($lastSegment) <= 15) {
                continue;
            }

            // AnaKategoriAd / AnaGrup_Ad → üst, AltKategoriAd / AltGrup_Ad → orta, Kategori → en alt
            if (in_array($lastLower, ['anakategoriad', 'anagrup_ad'], true)) {
                $level0 = $val;
            } elseif (in_array($lastLower, ['altkategoriad', 'altgrup_ad'], true)) {
                $level1 = $val;
            } elseif ($lastLower === 'kategori') {
                $level2 = $val;
            }
        }

        $parts = array_filter([$level0, $level1, $level2], static fn ($v) => $v !== null && $v !== '');
        if (count($parts) >= 2) {
            return implode(' > ', $parts);
        }

        // Yedek: Anahtar adında "anakategori/anagrup", "altkategori/altgrup" veya son segment "kategori" geçen tüm alanları tara
        $level0 = $level1 = $level2 = null;
        foreach ($flat as $key => $value) {
            if (!is_string($value)) {
                continue;
            }
            $val = trim($value);
            if ($val === '' || strlen($val) > 200 || $this->looksLikeHtml($val)) {
                continue;
            }
            if ($nameTag !== null && $key === $nameTag) {
                continue;
            }
            $keyNorm = preg_replace('/^[a-zA-Z0-9_]+:/u', '', $key);
            $keyLower = mb_strtolower($keyNorm, 'UTF-8');
            $segments = explode('.', $keyNorm);
            $lastLower = mb_strtolower(trim((string) end($segments)), 'UTF-8');
            if (preg_match('/id$|_kod$/u', $lastLower)) {
                continue;
            }

            if ((str_contains($keyLower, 'anakategori') || str_contains($keyLower, 'anagrup')) && $level0 === null) {
                $level0 = $val;
            } elseif ((str_contains($keyLower, 'altkategori') || str_contains($keyLower, 'altgrup')) && $level1 === null) {
                $level1 = $val;
            } elseif (($lastLower === 'kategori' || preg_match('/\.kategori$/u', $keyNorm)) && $level2 === null) {
                if (!str_contains($keyLower, 'anakategori') && !str_contains($keyLower, 'altkategori') && !str_contains($keyLower, 'anagrup') && !str_contains($keyLower, 'altgrup')) {
                    $level2 = $val;
                }
            }
        }

        $parts = array_filter([$level0, $level1, $level2], static fn ($v) => $v !== null && $v !== '');
        if (count($parts) >= 2) {
            return implode(' > ', $parts);
        }

        return null;
    }

    /** Ürün adı/fiyat vb. alanları hariç tut; anahtar "kategori" içeriyorsa hariçe alma (Kategoriler.Ad vb.) */
    private function isExcludedKey(string $key): bool
    {
        $keyLower = mb_strtolower($key, 'UTF-8');
        if (preg_match('/kategori|category|kat\.|kategoriler|grup|group/i', $keyLower)) {
            return false;
        }
        $lastSegment = str_contains($keyLower, '.') ? explode('.', $keyLower) : [$keyLower];
        $lastSegment = end($lastSegment);
        foreach (self::CATEGORY_EXCLUDE_KEYS as $ex) {
            if ($lastSegment === $ex || $keyLower === $ex) {
                return true;
            }
        }
        return false;
    }

    /**
     * İndeksli anahtarlardan tam kategori ağacını oluşturur (üst + tüm alt kategoriler).
     * Kategori.0.Ad, Kategori.1.Ad, Kategoriler.Kategori.0.Deger vb. tüm kademeleri toplar.
     */
    private function buildCategoryPathFromIndexedKeys(array $flat, ?string $nameTag): ?string
    {
        $candidates = [];
        $nameSuffixes = ['Ad', 'Name', 'Title', 'Value', 'Deger', 'Text', 'Label', 'Ozellik'];

        foreach ($flat as $key => $value) {
            if (!is_string($value) || trim($value) === '') {
                continue;
            }
            if ($this->looksLikeHtml(trim($value))) {
                continue;
            }
            if ($nameTag !== null && $key === $nameTag) {
                continue;
            }
            if ($this->isExcludedKey($key)) {
                continue;
            }

            // Kategoriler.Kategori.0.Ad, .1.Deger, Kategoriler.0 vb. (isim içeren alanlar)
            if (preg_match('/\.(\d+)(?:\.([A-Za-zÖöÜüŞşİıĞğÇç]+))?$/u', $key, $m)) {
                $index = (int) $m[1];
                $suffix = $m[2] ?? '';
                $base = preg_replace('/\.\d+(?:\.[A-Za-zÖöÜüŞşİıĞğÇç]+)?$/u', '', $key);
                if (!preg_match('/kategori|category|kat|grup|group/i', $base)) {
                    continue;
                }
                // UrunKodu, Kod vb. değil; isim/başlık alanı olsun
                if ($suffix !== '' && !in_array($suffix, $nameSuffixes, true)) {
                    continue;
                }
                $val = trim($value);
                if (strlen($val) > 200) {
                    continue;
                }
                // Aynı indeks için .Ad öncelikli, sonra .Deger/.Name
                if (!isset($candidates[$index]) || in_array($suffix, ['Ad', 'Name', 'Title'], true)) {
                    $candidates[$index] = $val;
                }
            }
            // Kategori1, Kategori2 gibi
            if (preg_match('/^(.*?)(\d+)$/u', $key, $m)) {
                $base = $m[1];
                $idx = (int) $m[2];
                if (preg_match('/kategori|category|kat|grup|group/i', $base)) {
                    $candidates[$idx] = trim($value);
                }
            }
        }

        if ($candidates === []) {
            return null;
        }

        ksort($candidates, SORT_NUMERIC);
        $path = implode(' > ', $candidates);

        return strlen($path) > 2 ? $path : null;
    }

    /**
     * İç içe XML yapısından kategori yolunu oluşturur.
     * Örn: Kategoriler.Kategori.Ad, Kategoriler.Kategori.AltKategori.Ad → üst > alt
     */
    private function buildCategoryPathFromNestedKeys(array $flat, ?string $nameTag): ?string
    {
        $nameSuffixes = ['Ad', 'Name', 'Title', 'Value', 'Deger', 'Text', 'Label'];
        $candidates = [];

        foreach ($flat as $key => $value) {
            if (!is_string($value) || trim($value) === '') {
                continue;
            }
            if ($this->looksLikeHtml(trim($value))) {
                continue;
            }
            if ($nameTag !== null && $key === $nameTag) {
                continue;
            }
            $keyLower = mb_strtolower($key, 'UTF-8');
            if (!preg_match('/kategori|category|kat\.|grup|group/i', $keyLower)) {
                continue;
            }
            $parts = explode('.', $key);
            $lastSegment = end($parts);
            if (!in_array($lastSegment, $nameSuffixes, true)) {
                continue;
            }
            $val = trim($value);
            if (strlen($val) > 200) {
                continue;
            }
            $candidates[$key] = $val;
        }

        if (count($candidates) < 2) {
            return null;
        }

        uksort($candidates, static fn ($a, $b) => strlen($a) <=> strlen($b));
        $path = implode(' > ', array_values($candidates));
        return str_contains($path, ' > ') ? $path : null;
    }

    /**
     * AnaKategori, AltKategori, UstKategori, Kategori1, Kategori2 vb. alanlardan
     * sıralı tam yol oluşturur (üst + alt kategoriler).
     */
    private function buildCategoryPathFromNamedLevels(array $flat, ?string $nameTag): ?string
    {
        // AnaKategoriAd > AltKategoriAd > Kategori (Güneş vb. feed) ve Kategori1/2/3, Level0/1/2 vb.
        $levelKeys = [
            0 => ['anakategoriad', 'anagrup_ad', 'anakategori', 'anagrup', 'ustkategori', 'rootcategory', 'parentcategory', 'kategori1', 'level0', 'kategori0'],
            1 => ['altkategoriad', 'altgrup_ad', 'altkategori', 'altgrup', 'ortakategori', 'childcategory', 'kategori2', 'level1'],
            2 => ['kategori', 'enaltkategori', 'altaltkategori', 'kategori3', 'level2', 'subcategory'],
            3 => ['kategori4', 'level3'],
            4 => ['kategori5', 'level4'],
        ];

        $byLevel = [];

        foreach ($flat as $key => $value) {
            if (!is_string($value) || trim($value) === '') {
                continue;
            }
            if ($this->looksLikeHtml(trim($value))) {
                continue;
            }
            if ($nameTag !== null && $key === $nameTag) {
                continue;
            }

            $keyNorm = preg_replace('/^[a-zA-Z0-9_]+:/u', '', $key);
            $parts = explode('.', $keyNorm);
            $lastSegment = trim(end($parts));
            $lastSegment = preg_replace('/^[a-zA-Z0-9_]+:/u', '', $lastSegment);
            $lastLower = mb_strtolower($lastSegment, 'UTF-8');

            foreach ($levelKeys as $level => $names) {
                if (in_array($lastLower, $names, true)) {
                    $val = trim($value);
                    if (strlen($val) <= 200) {
                        $byLevel[$level] = $val;
                    }
                    break;
                }
            }
        }

        if (count($byLevel) < 2) {
            return null;
        }

        ksort($byLevel, SORT_NUMERIC);
        return implode(' > ', $byLevel);
    }

    /**
     * XML içeriğini oku (önce disk; boşsa veya $forceRemote ise canlı URL).
     */
    private function getXmlContent(XmlFeed $feed, bool $forceRemote = false): ?string
    {
        if ($forceRemote && $feed->url) {
            try {
                $raw = $this->fetchUrlContents($feed->url);

                return $this->normalizeXmlString($raw);
            } catch (\Throwable $e) {
                return null;
            }
        }

        if ($feed->file_path && Storage::exists($feed->file_path)) {
            $raw = Storage::get($feed->file_path);
            if ($raw !== null && trim($raw) !== '') {
                return $this->normalizeXmlString($raw);
            }
        }

        if ($feed->url) {
            try {
                $raw = $this->fetchUrlContents($feed->url);

                return $this->normalizeXmlString($raw);
            } catch (\Throwable $e) {
                return null;
            }
        }

        return null;
    }

    /**
     * Uzak URL'den ham içerik (User-Agent, zaman aşımı, yönlendirme; başarısızsa stream fallback).
     */
    private function isPrivateOrReservedIp(string $ip): bool
    {
        // IPv4 için özel/rezerv aralıkları (basit ve hızlı).
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $long = ip2long($ip);
            if ($long === false) {
                return false;
            }
            $ranges = [
                ['start' => ip2long('10.0.0.0'), 'end' => ip2long('10.255.255.255')],      // 10/8
                ['start' => ip2long('172.16.0.0'), 'end' => ip2long('172.31.255.255')], // 172.16/12
                ['start' => ip2long('192.168.0.0'), 'end' => ip2long('192.168.255.255')], // 192.168/16
                ['start' => ip2long('127.0.0.0'), 'end' => ip2long('127.255.255.255')], // loopback
                ['start' => ip2long('169.254.0.0'), 'end' => ip2long('169.254.255.255')], // link-local
                ['start' => ip2long('0.0.0.0'), 'end' => ip2long('0.255.255.255')], // this network
            ];

            foreach ($ranges as $r) {
                if ($long >= $r['start'] && $long <= $r['end']) {
                    return true;
                }
            }

            // Çok basit blok: multicast (224.0.0.0/4) ve yukarısı rezervdir.
            $firstOctet = (int) explode('.', $ip)[0];
            if ($firstOctet >= 224) {
                return true;
            }

            return false;
        }

        // IPv6: loopback ve private ULAs'ları blokla (basit kontrol).
        $ipLower = strtolower($ip);
        if ($ipLower === '::1') {
            return true;
        }
        if (str_starts_with($ipLower, 'fc') || str_starts_with($ipLower, 'fd')) {
            return true;
        }
        if (str_starts_with($ipLower, 'fe80:')) {
            return true; // link-local
        }

        return false;
    }

    private function assertSafeUrl(string $url): void
    {
        $parts = parse_url($url);
        if (!is_array($parts)) {
            throw new \InvalidArgumentException('URL geçersiz.');
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        if (!in_array($scheme, ['http', 'https'], true)) {
            throw new \InvalidArgumentException('Sadece http/https URL izinlidir.');
        }

        $host = strtolower((string) ($parts['host'] ?? ''));
        if ($host === '') {
            throw new \InvalidArgumentException('URL host bilgisi eksik.');
        }

        // En basit SSRF blokları (localhost / loopback).
        if ($host === 'localhost' || $host === '127.0.0.1' || $host === '::1') {
            throw new \InvalidArgumentException('SSRF koruması: localhost ve loopback engellendi.');
        }

        // Host bir IP literal ise doğrudan blokla.
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            if ($this->isPrivateOrReservedIp($host)) {
                throw new \InvalidArgumentException('SSRF koruması: private/reserved IP engellendi.');
            }
            return;
        }

        // DNS çözümleyebiliyorsak, gelen IP'lere göre özel aralıkları engelle.
        // Çözümlenemezse (DNS problemi) güvenlik için engellemeden devam ediyoruz.
        $resolved = [];
        $records = @dns_get_record($host, DNS_A + DNS_AAAA);
        if (is_array($records) && $records !== []) {
            foreach ($records as $rec) {
                if (!empty($rec['ip'])) {
                    $resolved[] = (string) $rec['ip'];
                }
                if (!empty($rec['ipv6'])) {
                    $resolved[] = (string) $rec['ipv6'];
                }
            }
        } else {
            $maybeIp = @gethostbyname($host);
            if (is_string($maybeIp) && filter_var($maybeIp, FILTER_VALIDATE_IP)) {
                $resolved[] = $maybeIp;
            }
        }

        foreach ($resolved as $ip) {
            if ($this->isPrivateOrReservedIp($ip)) {
                throw new \InvalidArgumentException('SSRF koruması: domain private IPye çözümlendi (engellendi).');
            }
        }
    }

    private function fetchUrlContents(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            throw new \InvalidArgumentException('URL boş.');
        }

        $this->assertSafeUrl($url);

        // API bazı durumlarda farklı başlık/UA'ya göre farklı cevap döndürebiliyor.
        // Eski çalışan akışa daha yakın davranmak için önce `file_get_contents` ile indiriyoruz.
        $userAgent = 'Mozilla/5.0 (XML Importer)';
        $accept = 'application/xml, text/xml, application/rss+xml, */*;q=0.8';
        $dlTimeout = max(60, (int) config('xml_import.download_timeout', 600));

        $ctx = stream_context_create([
            'http' => [
                'timeout' => max(120, $dlTimeout),
                'ignore_errors' => true,
                'user_agent' => $userAgent,
                'header' => "Accept: {$accept}\r\n",
                'follow_location' => 1,
                'max_redirects' => 5,
            ],
            'https' => [
                'timeout' => max(120, $dlTimeout),
                'ignore_errors' => true,
                'user_agent' => $userAgent,
                'header' => "Accept: {$accept}\r\n",
                'follow_location' => 1,
                'max_redirects' => 5,
                'verify_peer' => (bool) config('xml_import.verify_peer', true),
                'verify_peer_name' => (bool) config('xml_import.verify_peer_name', true),
            ],
        ]);

        $raw = @file_get_contents($url, false, $ctx);
        if ($raw !== false && trim($raw) !== '') {
            return $raw;
        }

        // Son çare: Laravel HTTP client ile tekrar dene.
        $headers = [
            'User-Agent' => $userAgent,
            'Accept' => $accept,
        ];

        $lastError = null;
        $connTimeout = max(10, (int) config('xml_import.connect_timeout', 60));
        try {
            $response = Http::withHeaders($headers)
                ->timeout($dlTimeout)
                ->connectTimeout($connTimeout)
                ->get($url);

            if ($response->successful() && $response->body() !== '') {
                return $response->body();
            }

            $lastError = 'HTTP ' . $response->status();
            $body = $response->body();
            if ($body !== '') {
                $lastError .= ': ' . Str::limit(preg_replace('/\s+/u', ' ', $body), 400);
            }
        } catch (\Throwable $e) {
            $lastError = $e->getMessage();
        }

        throw new \RuntimeException('URL\'den veri alınamadı. ' . ($lastError ?? 'Bilinmeyen ağ hatası.'));
    }

    /**
     * BOM kaldır, başta/sondaki boşlukları temizle; HTML dönüşü varsa uyar.
     */
    private function normalizeXmlString(string $content): string
    {
        $content = trim($content);
        $bom = "\xEF\xBB\xBF";
        if (str_starts_with($content, $bom)) {
            $content = substr($content, strlen($bom));
        }
        if (str_starts_with($content, "\xFE\xFF") || str_starts_with($content, "\xFF\xFE")) {
            $content = substr($content, 2);
        }
        return $content;
    }

    /**
     * XML metnini ayrıştırır; hata olursa açıklayıcı mesaj döner.
     *
     * @return array{0: \SimpleXMLElement|null, 1: string|null} [xml, error]
     */
    private function parseXmlString(string $content): array
    {
        if ($content === '') {
            return [null, 'XML boş. Önce "İndir" ile dosyayı indirin veya kaynak URL\'nin doğru olduğundan emin olun.'];
        }
        if (stripos($content, '<!DOCTYPE html') !== false || stripos($content, '<html') !== false) {
            return [null, 'Kaynak XML değil, HTML dönmüş olabilir (ör. hata sayfası). URL veya indirilen dosyayı kontrol edin.'];
        }

        $trim = ltrim($content);
        // API erişim/uyarı metni bazen XML değil düz metin olarak dönüyor.
        // Basit kontrol: XML içinde mutlaka '<' bulunur.
        if ($trim !== '' && strpos($trim, '<') === false) {
            $preview = Str::limit(preg_replace('/\s+/u', ' ', $trim), 500);
            return [null, 'Sunucudan XML gelmedi. Gelen mesaj: ' . $preview];
        }

        if ($trim !== '' && ($trim[0] === '{' || $trim[0] === '[')) {
            $decoded = json_decode($content, true);
            $msg = is_array($decoded)
                ? json_encode($decoded, JSON_UNESCAPED_UNICODE)
                : (string) $content;

            return [null, 'Sunucu XML yerine JSON döndü (çoğunlukla API hata veya yetki mesajı). ' . Str::limit($msg, 500)];
        }
        if ($trim !== '' && $trim[0] === '"') {
            $decoded = json_decode($content, true);
            if (is_string($decoded)) {
                return [null, 'Sunucu XML yerine metin döndü (çoğunlukla IP / bayi yetkilendirmesi). Mesaj: ' . $decoded];
            }
        }

        libxml_use_internal_errors(true);
        libxml_clear_errors();
        // LIBXML_NONET: XML içindeki harici ağ erişimlerini engeller (XXE riskini azaltır).
        $xml = @simplexml_load_string($content, 'SimpleXMLElement', LIBXML_NOCDATA | LIBXML_NONET);
        $err = libxml_get_last_error();
        libxml_clear_errors();

        if ($xml !== false) {
            return [$xml, null];
        }
        $msg = $err ? trim($err->message) : 'Bilinmeyen ayrıştırma hatası.';
        $line = $err && $err->line ? " Satır {$err->line}." : '';
        return [null, "XML ayrıştırılamadı.{$line} {$msg}"];
    }

    /**
     * İsteğe bağlı: URL'den XML indirip dosyaya kaydeden manuel buton.
     */
    public function download(Request $request, XmlFeed $feed)
    {
        if (! $feed->url) {
            return response()->json(['error' => 'Bu kaynak için URL tanımlı değil.'], 400);
        }

        try {
            $rawBody = $this->fetchUrlContents($feed->url);
            $received = strlen($rawBody);

            $minBytes = (int) config('xml_import.min_expected_bytes', 2048);
            $warning = null;

            $content = $this->normalizeXmlString($rawBody);
            [$xml, $parseError] = $this->parseXmlString($content);
            if ($parseError !== null) {
                return response()->json(['error' => 'İndirilen dosya geçerli XML değil. ' . $parseError], 400);
            }

            // XML parse edildiyse devam ediyoruz. Çok küçük yanıt ise yalnızca uyarı olarak döndürülür.
            if ($minBytes > 0 && $received < $minBytes) {
                $preview = Str::limit(preg_replace('/\s+/u', ' ', $rawBody), 200);
                $warning = "XML küçük olabilir ({$received} bayt; eşik: {$minBytes}). Önizleme: {$preview}";
            }

            $current = "xml_sources/feed_{$feed->id}.xml";
            Storage::put($current, $content);
            $feed->update(['file_path' => $current]);

            $kb = round(strlen($content) / 1024, 1);
            $message = 'XML indirildi (~' . $kb . ' KB, ' . strlen($content) . ' bayt). Şimdi Etiket Ayarlarından taramayı yapabilirsiniz.';
            if ($warning) {
                $message .= ' Uyarı: ' . $warning;
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'saved_bytes' => strlen($content),
                'warning' => $warning,
                'path' => $current,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'İndirme hatası: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Frontend, aktarım tamamlandığında bu endpoint'i çağırıyor.
     * Şu an sadece OK dönüyor, log tutmuyoruz.
     */
    public function logImportCompleted(Request $request, XmlFeed $feed)
    {
        return response()->json(['ok' => true]);
    }

    /**
     * Kaynağı sil.
     */
    public function destroy(XmlFeed $feed)
    {
        if ($feed->file_path) {
            Storage::delete($feed->file_path);
        }

        $feed->delete();

        return redirect()
            ->route('admin.xml-import.index')
            ->with('success', 'Kaynak başarıyla silindi.');
    }
}

