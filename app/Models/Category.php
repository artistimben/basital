<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'image', 'parent_id', 'sort_order', 'margin_percent'];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /** Menüde görsel yoksa kullanılmak üzere kategorideki ilk ürünün resmi (örnek görsel). */
    public function sampleProduct()
    {
        return $this->hasOne(Product::class)->whereNotNull('image')->where('image', '!=', '')->orderBy('id');
    }

    /** Admin ve önizleme için tek resim URL’i (storage veya tam URL). */
    public function getImageUrlAttribute(): ?string
    {
        return self::imageToUrl($this->image);
    }

    /** Veritabanındaki resim yolu: tam URL, /storage/... veya products/... olabilir; mevcut istek base URL'i ile çalışan tek URL döndür. */
    private static function imageToUrl(?string $path): ?string
    {
        if (! $path || trim($path) === '') {
            return null;
        }
        $path = trim($path);
        $path = str_replace('\\', '/', $path);
        $base = rtrim(request()->getSchemeAndHttpHost() . request()->getBasePath(), '/');
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            $pathPart = parse_url($path, PHP_URL_PATH);
            return $base . ($pathPart ? '/' . ltrim($pathPart, '/') : '');
        }
        $path = ltrim($path, '/');
        $relative = str_starts_with($path, 'storage/') ? $path : 'storage/' . $path;
        return $base . '/' . ltrim($relative, '/');
    }

    /** Menü ikonu: önce kategori resmi, yoksa bu kategorideki ürünlerden biri; bu kategoride ürün yoksa alt kategorilerdeki ürün resimlerinden biri. Önbelleği kırmak için dosya tarihi eklenir. */
    public function getMenuImageUrlAttribute(): ?string
    {
        if ($this->image) {
            $url = self::imageToUrl($this->image);
            if ($url && Storage::disk('public')->exists($this->image)) {
                $url .= '?v=' . Storage::disk('public')->lastModified($this->image);
            }
            return $url;
        }
        $product = $this->sampleProduct ?? $this->sampleProduct()->first();
        if ($product?->image) {
            return self::imageToUrl($product->image);
        }
        // Bu kategoride ürün yoksa alt kategorilerdeki ürün resimlerinden biri kullan
        if ($this->relationLoaded('children')) {
            foreach ($this->children as $child) {
                $childUrl = $child->menu_image_url;
                if ($childUrl) {
                    return $childUrl;
                }
            }
        } else {
            $child = $this->children()->whereHas('products', fn ($q) => $q->whereNotNull('image')->where('image', '!=', ''))
                ->with(['products' => fn ($q) => $q->whereNotNull('image')->where('image', '!=', '')->limit(1)])
                ->first();
            if ($child && $child->products->isNotEmpty()) {
                return self::imageToUrl($child->products->first()->image);
            }
        }
        return null;
    }

    /** Üst kategoriler + kendisi (breadcrumb için sıralı liste). */
    public function getBreadcrumbPathAttribute(): array
    {
        $path = [];
        $cat = $this;
        while ($cat) {
            array_unshift($path, $cat);
            $cat = $cat->parent;
        }
        return $path;
    }

    /** Bu kategori + tüm alt kategorilerin id'leri (ürün listesi için). */
    public function getSelfAndDescendantIds(): array
    {
        $ids = [$this->id];
        foreach ($this->children as $child) {
            $ids = array_merge($ids, $child->getSelfAndDescendantIds());
        }
        return $ids;
    }
}
