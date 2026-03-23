<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Fiyat filtresi: ürünün TL eşdeğerine göre (currency != TRY/EUR ise exchange_rates ile çevrilir)
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');

        // Stok filtresi: yok / düşük / var
        $stockStatus = $request->input('stock_status'); // all|out|low|in

        // Durum filtresi: aktif / pasif
        $status = $request->input('status'); // all|active|inactive

        $needsExchangeJoin =
            ($minPrice !== null && $minPrice !== '' && is_numeric($minPrice)) ||
            ($maxPrice !== null && $maxPrice !== '' && is_numeric($maxPrice));

        if ($needsExchangeJoin) {
            $query->leftJoin('exchange_rates as er', 'products.currency', '=', 'er.currency_code')
                ->select('products.*');
        }

        $tlPriceExpr = DB::raw("
            CASE
                WHEN products.currency IN ('TRY', 'TL', '') OR er.rate IS NULL
                    THEN products.price
                ELSE products.price * er.rate
            END
        ");

        if ($needsExchangeJoin) {
            if ($minPrice !== null && $minPrice !== '' && is_numeric($minPrice)) {
                $query->whereRaw("$tlPriceExpr >= ?", [(float) $minPrice]);
            }
            if ($maxPrice !== null && $maxPrice !== '' && is_numeric($maxPrice)) {
                $query->whereRaw("$tlPriceExpr <= ?", [(float) $maxPrice]);
            }
        } else {
            // TL fiyatı filtrelenmiyorsa gereksiz join yapmayalım.
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        if ($stockStatus === 'out') {
            $query->where('stock', '<=', 0);
        } elseif ($stockStatus === 'low') {
            // UI tarafında stock < 5 kırmızıya düşüyor; burada aynı mantıkla eşleştirelim.
            $query->whereBetween('stock', [1, 4]);
        } elseif ($stockStatus === 'in') {
            $query->where('stock', '>=', 5);
        }

        $products = $query->orderBy('created_at', 'desc')
            ->paginate(20)
            ->appends($request->query());

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'currency' => 'nullable|string|in:TRY,USD,EUR',
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_currency' => 'nullable|string|in:TRY,USD,EUR',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'barcode' => 'nullable|string|max:100',
            'desi' => 'nullable|numeric|min:0',
            'vat' => 'nullable|integer',
            'image_file' => 'nullable|image|max:2048',
            'additional_images_files.*' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(4);
        $data['is_active'] = $request->boolean('is_active');
        $data['featured'] = $request->boolean('featured');

        // Ana Dosya Yükleme
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('products', 'public');
            $data['image'] = Storage::url($path);
        }

        // Ek Resimleri İşle (URL + Dosya)
        $gallery = [];
        if ($request->filled('additional_images_txt')) {
            $gallery = array_filter(array_map('trim', explode("\n", $request->additional_images_txt)));
        }
        if ($request->hasFile('additional_images_files')) {
            foreach ($request->file('additional_images_files') as $file) {
                $path = $file->store('products', 'public');
                $gallery[] = Storage::url($path);
            }
        }
        $data['additional_images'] = $gallery;

        $product = Product::create($data);

        // Teknik Özellikler
        if ($request->has('specs')) {
            foreach ($request->specs as $spec) {
                if (!empty($spec['key']) && !empty($spec['val'])) {
                    $product->specs()->create([
                        'spec_name' => $spec['key'],
                        'spec_value' => $spec['val']
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Ürün başarıyla eklendi.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'currency' => 'nullable|string|in:TRY,USD,EUR',
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_currency' => 'nullable|string|in:TRY,USD,EUR',
            'stock' => 'required|integer|min:0',
            'barcode' => 'nullable|string|max:100',
            'desi' => 'nullable|numeric|min:0',
            'vat' => 'nullable|integer',
            'image_file' => 'nullable|image|max:2048',
            'additional_images_files.*' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->boolean('is_active');
        $data['featured'] = $request->boolean('featured');

        // Ana Dosya Yükleme
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('products', 'public');
            $data['image'] = Storage::url($path);
        }

        // Ek Resimleri İşle (URL + Dosya)
        $gallery = [];
        if ($request->has('additional_images_txt')) {
            $gallery = array_filter(array_map('trim', explode("\n", $request->additional_images_txt)));
        }
        if ($request->hasFile('additional_images_files')) {
            foreach ($request->file('additional_images_files') as $file) {
                $path = $file->store('products', 'public');
                $gallery[] = Storage::url($path);
            }
        }
        $data['additional_images'] = array_unique($gallery);

        $product->update($data);

        // Teknik Özellikler
        $product->specs()->delete();
        if ($request->has('specs')) {
            foreach ($request->specs as $spec) {
                if (!empty($spec['key']) && !empty($spec['val'])) {
                    $product->specs()->create([
                        'spec_name' => $spec['key'],
                        'spec_value' => $spec['val']
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Ürün güncellendi.');
    }

    /**
     * Ürün açıklamasındaki HTML tablodan teknik özellikleri çıkarıp kaydeder (mevcut spec'lerin üzerine yazar).
     */
    public function extractSpecsFromDescription(Product $product)
    {
        $html = trim((string) $product->description);
        if ($html === '' || stripos($html, '<table') === false || stripos($html, '<td') === false) {
            return redirect()->route('admin.products.edit', $product)->with('error', 'Açıklamada tablo bulunamadı.');
        }

        $specs = $this->parseSpecsFromHtmlTable($html);
        if (empty($specs)) {
            return redirect()->route('admin.products.edit', $product)->with('error', 'Tabloda geçerli özellik satırı bulunamadı.');
        }

        $product->specs()->delete();
        foreach ($specs as $s) {
            $product->specs()->create(['spec_name' => $s['spec_name'], 'spec_value' => $s['spec_value']]);
        }

        return redirect()->route('admin.products.edit', $product)->with('success', count($specs) . ' teknik özellik açıklamadan eklendi.');
    }

    private function parseSpecsFromHtmlTable(string $html): array
    {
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
            $name = trim(preg_replace('/\s+/u', ' ', $cells->item(0)->textContent));
            $value = trim(preg_replace('/\s+/u', ' ', $cells->item(1)->textContent));
            if ($name !== '' && $value !== '' && strlen($name) <= 255 && strlen($value) <= 500) {
                $specs[] = ['spec_name' => $name, 'spec_value' => $value];
            }
        }
        return $specs;
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Ürün silindi.');
    }

    public function deleteAll()
    {
        Product::query()->delete();
        return redirect()->route('admin.products.index')->with('success', 'Tüm ürünler başarıyla silindi.');
    }
}
