<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentOption extends Model
{
    protected $fillable = [
        'type',
        'title',
        'bank_name',
        'account_holder',
        'iban',
        'customer_instructions',
        'internal_notes',
        'pos_provider',
        'merchant_id',
        'terminal_id',
        'store_key',
        'api_key',
        'api_secret',
        'callback_url',
        'installment_options',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'installment_options' => 'array',
        ];
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'bank_transfer' => 'Banka hesabı (havale/EFT)',
            'virtual_pos' => 'Sanal POS',
            default => $this->type,
        };
    }

    public function summaryForAdmin(): string
    {
        if ($this->type === 'bank_transfer') {
            $clean = preg_replace('/\s+/', '', (string) $this->iban);
            $ibanHint = $clean !== '' ? ('…' . substr($clean, -4)) : null;
            $parts = array_filter([$this->bank_name, $ibanHint]);

            return $parts !== [] ? implode(' · ', $parts) : '—';
        }

        if ($this->type === 'virtual_pos') {
            return trim(($this->pos_provider ?: 'POS') . ($this->merchant_id ? ' · ' . $this->merchant_id : ''));
        }

        return '—';
    }
}
