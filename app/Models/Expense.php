<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = ['date', 'description', 'category', 'amount', 'reference', 'notes'];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];
}
