<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@vibezz-perfumes.pl',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '+48 22 123 45 67',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Anna Kowalska',
            'email' => 'anna@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone' => '+48 501 234 567',
            'address' => 'ul. Marszałkowska 10/5',
            'city' => 'Warszawa',
            'postal_code' => '00-624',
            'country' => 'Polska',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Piotr Nowak',
            'email' => 'piotr@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone' => '+48 502 345 678',
            'address' => 'ul. Floriańska 22',
            'city' => 'Kraków',
            'postal_code' => '31-021',
            'country' => 'Polska',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Katarzyna Wiśniewska',
            'email' => 'kasia@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone' => '+48 503 456 789',
            'address' => 'ul. Piotrkowska 100',
            'city' => 'Łódź',
            'postal_code' => '90-004',
            'country' => 'Polska',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Michał Zieliński',
            'email' => 'michal@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone' => '+48 504 567 890',
            'address' => 'ul. Gdańska 45/3',
            'city' => 'Gdańsk',
            'postal_code' => '80-834',
            'country' => 'Polska',
            'email_verified_at' => now(),
        ]);
    }
}
