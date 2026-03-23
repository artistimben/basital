<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    protected $fillable = [
        'name',
        'description',
        'type',
        'cost',
        'min_order_amount',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public const TYPE_FIXED = 'fixed';
    public const TYPE_FREE_OVER = 'free_over';
    public const TYPE_WEIGHT_BASED = 'weight_based';

    public function orders()
    {
        return $this->hasMany(Order::class, 'shipping_method_id');
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_FREE_OVER => 'Belirli tutar üzeri ücretsiz',
            self::TYPE_WEIGHT_BASED => 'Ağırlığa göre',
            default => 'Sabit ücret',
        };
    }

    /**
     * Sepet ara toplamına göre bu kargo yönteminin ücretini hesaplar.
     */
    public function getCostForSubtotal(float $subtotal): float
    {
        if ($this->type === self::TYPE_FREE_OVER
            && $this->min_order_amount !== null
            && $subtotal >= (float) $this->min_order_amount) {
            return 0.0;
        }
        return (float) $this->cost;
    }
}
