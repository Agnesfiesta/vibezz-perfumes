<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_amount',
        'max_uses',
        'used_count',
        'is_active',
        'starts_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'max_uses' => 'integer',
            'used_count' => 'integer',
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function isValid(): bool
    {
        if (!$this->is_active) return false;

        if ($this->starts_at && $this->starts_at->isFuture()) return false;

        if ($this->expires_at && $this->expires_at->isPast()) return false;

        if ($this->max_uses && $this->used_count >= $this->max_uses) return false;

        return true;
    }

    public function getDiscountAmount(float $subtotal): float
    {
        if ($this->min_order_amount && $subtotal < $this->min_order_amount) {
            return 0;
        }

        if ($this->type === 'percentage') {
            return round($subtotal * ($this->value / 100), 2);
        }

        if ($this->type === 'fixed') {
            return min($this->value, $subtotal);
        }

        if ($this->type === 'free_shipping') {
            return 0; // handled separately
        }

        return 0;
    }

    public function isFreeShipping(): bool
    {
        return $this->type === 'free_shipping';
    }

    public function incrementUsage(): void
    {
        $this->increment('used_count');
    }
}
