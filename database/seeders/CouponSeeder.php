<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        Coupon::create([
            'code' => 'WELCOME10',
            'type' => 'percentage',
            'value' => 10,
            'min_order_amount' => 100,
            'max_uses' => 500,
            'used_count' => 23,
            'is_active' => true,
            'starts_at' => '2024-01-01 00:00:00',
            'expires_at' => '2024-12-31 23:59:59',
        ]);

        Coupon::create([
            'code' => 'VIBEZZ20',
            'type' => 'percentage',
            'value' => 20,
            'min_order_amount' => 200,
            'max_uses' => 100,
            'used_count' => 5,
            'is_active' => true,
            'starts_at' => '2024-01-01 00:00:00',
            'expires_at' => '2024-06-30 23:59:59',
        ]);

        Coupon::create([
            'code' => 'FREESHIPPL',
            'type' => 'free_shipping',
            'value' => 0,
            'min_order_amount' => 150,
            'max_uses' => null,
            'used_count' => 45,
            'is_active' => true,
            'starts_at' => '2024-01-01 00:00:00',
            'expires_at' => '2024-12-31 23:59:59',
        ]);
    }
}
