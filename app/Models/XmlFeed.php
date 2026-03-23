<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class XmlFeed extends Model
{
    protected $fillable = [
        'name',
        'url',
        'file_path',
        'product_tag',
        'primary_key',
        'category_separator',
        'update_categories_from_xml',
        'category_parent_id',
        'field_mapping',
        'category_mapping',
        'is_active',
        'sync_interval_minutes',
        'stock_threshold',
        'last_import_at',
    ];

    protected $casts = [
        'field_mapping' => 'array',
        'category_mapping' => 'array',
        'last_import_at' => 'datetime',
        'is_active' => 'boolean',
        'update_categories_from_xml' => 'boolean',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'xml_feed_id');
    }

    public function categoryParent()
    {
        return $this->belongsTo(Category::class, 'category_parent_id');
    }
}

