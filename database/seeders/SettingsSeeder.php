<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'shop_name', 'value' => 'Vibezz Perfumes', 'group' => 'general'],
            ['key' => 'shop_company', 'value' => 'Vibezz Perfumes Sp. z o.o.', 'group' => 'general'],
            ['key' => 'shop_address', 'value' => 'ul. Kwiatowa 15', 'group' => 'general'],
            ['key' => 'shop_city', 'value' => 'Warszawa', 'group' => 'general'],
            ['key' => 'shop_postal', 'value' => '00-001', 'group' => 'general'],
            ['key' => 'shop_nip', 'value' => '5250000000', 'group' => 'general'],
            ['key' => 'shop_phone', 'value' => '+48 22 123 45 67', 'group' => 'general'],
            ['key' => 'shop_email', 'value' => 'kontakt@vibezz-perfumes.pl', 'group' => 'general'],
            ['key' => 'shop_currency', 'value' => 'PLN', 'group' => 'general'],

            // Shipping
            ['key' => 'shipping_inpost_paczkomat', 'value' => '12.99', 'group' => 'shipping'],
            ['key' => 'shipping_inpost_kurier', 'value' => '16.99', 'group' => 'shipping'],
            ['key' => 'shipping_dpd_kurier', 'value' => '14.99', 'group' => 'shipping'],
            ['key' => 'shipping_free_threshold', 'value' => '299', 'group' => 'shipping'],

            // SEO
            ['key' => 'seo_title', 'value' => 'Vibezz Perfumes - Ekskluzywne perfumy online', 'group' => 'seo'],
            ['key' => 'seo_description', 'value' => 'Odkryj unikalne kompozycje zapachowe Vibezz Perfumes. Perfumy damskie, męskie i unisex najwyższej jakości. Darmowa dostawa od 299 zł.', 'group' => 'seo'],
            ['key' => 'seo_keywords', 'value' => 'perfumy, perfumy damskie, perfumy męskie, perfumy unisex, sklep z perfumami, Vibezz', 'group' => 'seo'],

            // Social
            ['key' => 'social_facebook', 'value' => 'https://facebook.com/vibezzperfumes', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/vibezzperfumes', 'group' => 'social'],
            ['key' => 'social_tiktok', 'value' => 'https://tiktok.com/@vibezzperfumes', 'group' => 'social'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
