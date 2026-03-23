<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeaderMenuCategory extends Model
{
    protected $fillable = ['category_id', 'sort_order'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
