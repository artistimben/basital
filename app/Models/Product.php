<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'xml_feed_id', 'category_id', 'name', 'slug', 'description', 'brand',
        'price', 'purchase_price', 'purchase_currency', 'currency', 'vat', 'stock', 'desi', 'barcode', 'sku',
        'is_active', 'featured', 'image', 'additional_images'
    ];

    /**
     * Döviz fiyatını TL'ye çevirerek döner.
     */
    public function getTlPriceAttribute()
    {
        if ($this->currency === 'TRY' || $this->currency === 'TL' || !$this->currency) {
            return $this->price;
        }

        // Kuru çek (önbelleğe alma eklenebilir)
        $rate = \App\Models\ExchangeRate::where('currency_code', $this->currency)->first();

        if ($rate && $rate->rate > 0) {
            return $this->price * $rate->rate;
        }

        // Kur bulunamazsa mecburen fiyatı kendi cinsinden ama eksik döner
        return $this->price;
    }

    /**
     * Ürünün gerçekten gösterilebilir bir resmi var mı (XML'den boş/ürün adı vb. gelenleri sayma).
     */
    public function hasImage(): bool
    {
        $img = $this->image;
        if ($img === null || $img === '') {
            return false;
        }
        $img = trim((string) $img);
        if ($img === '') {
            return false;
        }
        return self::looksLikeImageUrl($img);
    }

    /**
     * Verilen string resim URL/path gibi mi (yoksa ürün adı vb. metin mi).
     */
    public static function looksLikeImageUrl(string $value): bool
    {
        $v = trim($value);
        if ($v === '') {
            return false;
        }
        $vLower = mb_strtolower($v, 'UTF-8');
        if (str_starts_with($v, 'http://') || str_starts_with($v, 'https://') || str_starts_with($v, '//') || str_starts_with($v, '/')) {
            return true;
        }
        if (str_contains($vLower, '.jpg') || str_contains($vLower, '.jpeg') || str_contains($vLower, '.png')
            || str_contains($vLower, '.gif') || str_contains($vLower, '.webp')) {
            return true;
        }
        if (str_starts_with($vLower, 'storage/') || str_starts_with($v, 'storage/')) {
            return true;
        }
        return false;
    }

    /**
     * Resim URL'si: harici (http) ise olduğu gibi, yerel path ise asset() ile.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->hasImage()) {
            return null;
        }
        $img = trim((string) $this->image);
        if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
            return $img;
        }
        return asset($img);
    }

    /**
     * Galeri görselleri: ana görsel + ek görseller (tekrarsız, sadece geçerli URL/path).
     *
     * @return array<int, string>
     */
    public function getGalleryImagesAttribute(): array
    {
        $images = [];

        if ($this->hasImage()) {
            $images[] = (string) $this->image_url;
        }

        foreach ((array) ($this->additional_images ?? []) as $img) {
            $img = trim((string) $img);
            if ($img === '' || ! self::looksLikeImageUrl($img)) {
                continue;
            }
            $images[] = (str_starts_with($img, 'http://') || str_starts_with($img, 'https://'))
                ? $img
                : asset($img);
        }

        return array_values(array_unique($images));
    }

    /**
     * Açıklama: Teknik özellikler ayrı blokta gösteriliyorsa, açıklamadaki tabloyu kaldır (çift yazılmayı önler).
     */
    public function getDescriptionForDisplayAttribute(): string
    {
        $html = (string) ($this->description ?? '');
        if ($this->relationLoaded('specs') && $this->specs->count() > 0) {
            $html = (string) preg_replace('/<table\b[^>]*>.*?<\/table>/is', '', $html);
        } elseif (! $this->relationLoaded('specs') && $this->specs()->exists()) {
            $html = (string) preg_replace('/<table\b[^>]*>.*?<\/table>/is', '', $html);
        }

        // Güvenlik: Description HTML olarak `{!! !!}` ile basılıyor.
        // Admin/XML içeriğinden gelebilecek XSS riskini azaltmak için basit temizleme yapıyoruz.
        $html = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $html);
        // Inline event handler'ları (onerror=, onclick= vb.) kaldır.
        $html = preg_replace('/\son\w+\s*=\s*([\'"])[^\'"]*\1/iu', '', $html);
        // javascript: ile başlayan href/src değerlerini bloke et.
        $html = preg_replace('/(href|src)\s*=\s*([\'"])\s*javascript:[^\'"]*\2/iu', '$1="#"', $html);

        return trim((string) $html);
    }

    /**
     * TL formatında görüntüleme için yardımcı.
     */
    public function getFormattedTlPriceAttribute()
    {
        return number_format($this->tl_price, 2, ',', '.') . ' TL';
    }

    protected $casts = [
        'additional_images' => 'array',
        'is_active' => 'boolean',
        'featured' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function xmlFeed()
    {
        return $this->belongsTo(XmlFeed::class, 'xml_feed_id');
    }

    public function specs()
    {
        return $this->hasMany(ProductSpec::class);
    }

    public function attributeValues()
    {
        return $this->belongsToMany(AttributeValue::class, 'product_attributes')
            ->withTimestamps();
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(ProductReview::class)->where('is_approved', true);
    }

    public function questions()
    {
        return $this->hasMany(ProductQuestion::class);
    }

    public function approvedQuestions()
    {
        return $this->hasMany(ProductQuestion::class)->where('status', 'approved');
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
