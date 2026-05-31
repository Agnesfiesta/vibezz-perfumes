<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'payment_status',
        'payment_method',
        'shipping_method',
        'subtotal',
        'shipping_cost',
        'discount',
        'total',
        'coupon_code',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'postal_code',
        'country',
        'shipping_name',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'shipping_country',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'VBZ';
        $date = now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -4));
        return "{$prefix}-{$date}-{$random}";
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'new' => 'Nowe',
            'confirmed' => 'Potwierdzone',
            'processing' => 'W realizacji',
            'shipped' => 'Wysłane',
            'delivered' => 'Dostarczone',
            'cancelled' => 'Anulowane',
            'returned' => 'Zwrócone',
            default => 'Nieznany',
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match($this->payment_status) {
            'pending' => 'Oczekuje',
            'paid' => 'Opłacone',
            'failed' => 'Nieudane',
            'refunded' => 'Zwrócone',
            default => 'Nieznany',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'new' => 'blue',
            'confirmed' => 'indigo',
            'processing' => 'yellow',
            'shipped' => 'purple',
            'delivered' => 'green',
            'cancelled' => 'red',
            'returned' => 'gray',
            default => 'gray',
        };
    }
}
