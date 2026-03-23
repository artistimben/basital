<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopMenuItem extends Model
{
    public const ROW_TOP = 'top';
    public const ROW_CATEGORY = 'category';

    protected $fillable = [
        'row',
        'title',
        'url',
        'category_id',
        'sort_order',
        'is_active',
        'open_in_new_tab',
        'css_class',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'open_in_new_tab' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /** Başlık: kategoriye bağlıysa kategorinin adı, değilse title. */
    public function getDisplayTitleAttribute(): string
    {
        return $this->category_id && $this->category
            ? $this->category->name
            : $this->title;
    }

    /** URL: kategoriye bağlıysa kategori sayfası, değilse url. */
    public function getDisplayUrlAttribute(): string
    {
        if ($this->category_id && $this->category) {
            return route('products.category', $this->category->slug);
        }
        return $this->url;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeForRow($query, string $row)
    {
        return $query->where('row', $row);
    }
}
