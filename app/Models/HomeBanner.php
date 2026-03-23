<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeBanner extends Model
{
    protected $fillable = [
        'product_id',
        'title',
        'link_url',
        'image',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->product_id && $this->product?->hasImage()) {
            return $this->product->image_url;
        }
        if (! $this->image) {
            return null;
        }
        $path = $this->image;
        if (str_starts_with($path, 'http')) {
            return $path;
        }
        return asset('storage/' . ltrim($path, '/'));
    }

    public function getDisplayTitleAttribute(): string
    {
        if ($this->product_id && $this->product) {
            return $this->product->name;
        }
        return $this->title ?? '';
    }

    public function getDisplayUrlAttribute(): string
    {
        if ($this->product_id && $this->product) {
            return route('products.show', $this->product->slug);
        }
        return $this->link_url ?? '#';
    }
}
