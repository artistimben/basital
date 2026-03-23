<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuilderPart extends Model
{
    protected $fillable = ['label', 'slug', 'sort_order', 'is_required'];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'builder_part_category');
    }

    /** Bu parça tipi için aktif ürünler (atanan tüm kategorilerden). */
    public function getProductsAttribute()
    {
        $categoryIds = $this->categories()->pluck('categories.id');
        if ($categoryIds->isEmpty()) {
            return collect();
        }
        return \App\Models\Product::whereIn('category_id', $categoryIds)
            ->where('is_active', true)
            ->with('specs')
            ->orderBy('name')
            ->get();
    }
}
