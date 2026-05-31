<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Order 1 - Anna
        $order1 = Order::create([
            'user_id' => 2,
            'order_number' => 'VBZ-20240115-A1B2',
            'status' => 'delivered',
            'payment_status' => 'paid',
            'payment_method' => 'przelewy24',
            'shipping_method' => 'inpost_paczkomat',
            'subtotal' => 389.98,
            'shipping_cost' => 12.99,
            'discount' => 0,
            'total' => 402.97,
            'name' => 'Anna Kowalska',
            'email' => 'anna@example.com',
            'phone' => '+48 501 234 567',
            'address' => 'ul. Marszałkowska 10/5',
            'city' => 'Warszawa',
            'postal_code' => '00-624',
            'country' => 'Polska',
            'created_at' => '2024-01-15 14:30:00',
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => 1,
            'product_name' => 'Astrolux',
            'product_sku' => 'VBZ-AST-001',
            'quantity' => 1,
            'price' => 199.99,
            'total' => 199.99,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => 2,
            'product_name' => 'Velvet Rose',
            'product_sku' => 'VBZ-VLR-002',
            'quantity' => 1,
            'price' => 189.99,
            'total' => 189.99,
        ]);

        // Order 2 - Piotr
        $order2 = Order::create([
            'user_id' => 3,
            'order_number' => 'VBZ-20240120-C3D4',
            'status' => 'shipped',
            'payment_status' => 'paid',
            'payment_method' => 'blik',
            'shipping_method' => 'dpd_kurier',
            'subtotal' => 169.99,
            'shipping_cost' => 14.99,
            'discount' => 17.00,
            'total' => 167.98,
            'coupon_code' => 'WELCOME10',
            'name' => 'Piotr Nowak',
            'email' => 'piotr@example.com',
            'phone' => '+48 502 345 678',
            'address' => 'ul. Floriańska 22',
            'city' => 'Kraków',
            'postal_code' => '31-021',
            'country' => 'Polska',
            'created_at' => '2024-01-20 09:15:00',
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => 4,
            'product_name' => 'Vibezz Night',
            'product_sku' => 'VBZ-VBN-004',
            'quantity' => 1,
            'price' => 169.99,
            'total' => 169.99,
        ]);

        // Order 3 - Katarzyna
        $order3 = Order::create([
            'user_id' => 4,
            'order_number' => 'VBZ-20240125-E5F6',
            'status' => 'processing',
            'payment_status' => 'paid',
            'payment_method' => 'przelewy24',
            'shipping_method' => 'inpost_kurier',
            'subtotal' => 509.97,
            'shipping_cost' => 0,
            'discount' => 0,
            'total' => 509.97,
            'name' => 'Katarzyna Wiśniewska',
            'email' => 'kasia@example.com',
            'phone' => '+48 503 456 789',
            'address' => 'ul. Piotrkowska 100',
            'city' => 'Łódź',
            'postal_code' => '90-004',
            'country' => 'Polska',
            'notes' => 'Proszę o zapakowanie na prezent.',
            'created_at' => '2024-01-25 16:45:00',
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => 3,
            'product_name' => 'Golden Mist',
            'product_sku' => 'VBZ-GLM-003',
            'quantity' => 1,
            'price' => 259.99,
            'total' => 259.99,
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => 7,
            'product_name' => 'Ocean Breeze',
            'product_sku' => 'VBZ-OCB-007',
            'quantity' => 1,
            'price' => 149.99,
            'total' => 149.99,
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => 5,
            'product_name' => 'Titan Force',
            'product_sku' => 'VBZ-TTF-005',
            'quantity' => 1,
            'price' => 129.99,
            'total' => 129.99,
        ]);

        // Order 4 - Michał (new, pending)
        $order4 = Order::create([
            'user_id' => 5,
            'order_number' => 'VBZ-20240130-G7H8',
            'status' => 'new',
            'payment_status' => 'pending',
            'payment_method' => 'przelew_tradycyjny',
            'shipping_method' => 'dpd_kurier',
            'subtotal' => 349.99,
            'shipping_cost' => 14.99,
            'discount' => 0,
            'total' => 364.98,
            'name' => 'Michał Zieliński',
            'email' => 'michal@example.com',
            'phone' => '+48 504 567 890',
            'address' => 'ul. Gdańska 45/3',
            'city' => 'Gdańsk',
            'postal_code' => '80-834',
            'country' => 'Polska',
            'created_at' => '2024-01-30 11:20:00',
        ]);

        OrderItem::create([
            'order_id' => $order4->id,
            'product_id' => 9,
            'product_name' => 'Midnight Oud',
            'product_sku' => 'VBZ-MNO-009',
            'quantity' => 1,
            'price' => 349.99,
            'total' => 349.99,
        ]);
    }
}
