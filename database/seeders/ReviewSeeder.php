<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $reviews = [
            ['user_id' => 2, 'product_id' => 1, 'rating' => 5, 'title' => 'Absolutnie cudowny!', 'content' => 'Astrolux to mój nowy ulubiony zapach. Trwałość niesamowita, a kompozycja jest po prostu magiczna. Polecam każdej kobiecie!', 'is_approved' => true],
            ['user_id' => 4, 'product_id' => 1, 'rating' => 4, 'title' => 'Bardzo ładny zapach', 'content' => 'Piękna kompozycja, ale trochę za intensywna na lato. Idealny na jesień i zimę.', 'is_approved' => true],
            ['user_id' => 2, 'product_id' => 2, 'rating' => 5, 'title' => 'Elegancja w butelce', 'content' => 'Velvet Rose to kwintesencja elegancji. Róża jest tu pięknie podana, nie jest banalna. Kocham!', 'is_approved' => true],
            ['user_id' => 4, 'product_id' => 2, 'rating' => 5, 'title' => 'Idealny na prezent', 'content' => 'Kupiłam jako prezent dla mamy i obie jesteśmy zachwycone. Piękny zapach i opakowanie.', 'is_approved' => true],
            ['user_id' => 3, 'product_id' => 4, 'rating' => 5, 'title' => 'Najlepsze męskie perfumy!', 'content' => 'Vibezz Night to absolutny hit. Dostaję mnóstwo komplementów. Trwałość rewelacyjna.', 'is_approved' => true],
            ['user_id' => 5, 'product_id' => 4, 'rating' => 4, 'title' => 'Solidny zapach', 'content' => 'Bardzo dobry zapach na wieczorne wyjścia. Mocny i tajemniczy. Minus za niezbyt dużą trwałość w letnie dni.', 'is_approved' => true],
            ['user_id' => 3, 'product_id' => 5, 'rating' => 5, 'title' => 'Energia na cały dzień', 'content' => 'Titan Force dodaje energii rano. Świeży, dynamiczny - idealny do pracy i na siłownię.', 'is_approved' => true],
            ['user_id' => 5, 'product_id' => 5, 'rating' => 4, 'title' => 'Dobry codzienny zapach', 'content' => 'Przyjemny i nieobciążający zapach na co dzień. Dobra cena za taką jakość.', 'is_approved' => true],
            ['user_id' => 2, 'product_id' => 7, 'rating' => 5, 'title' => 'Jak spacer nad morzem', 'content' => 'Ocean Breeze naprawdę przenosi nad morze. Świeży, czysty, relaksujący. Noszę codziennie!', 'is_approved' => true],
            ['user_id' => 3, 'product_id' => 7, 'rating' => 4, 'title' => 'Uniwersalny i przyjemny', 'content' => 'Bardzo przyjemny zapach, który pasuje zarówno kobiecie jak i mężczyźnie. Polecam na lato.', 'is_approved' => true],
            ['user_id' => 4, 'product_id' => 8, 'rating' => 5, 'title' => 'Zen w butelce', 'content' => 'Zen Garden to prawdziwy relaks w płynie. Zielona herbata i lotos tworzą niesamowicie uspokajający zapach.', 'is_approved' => true],
            ['user_id' => 2, 'product_id' => 9, 'rating' => 5, 'title' => 'Luksus w czystej postaci', 'content' => 'Midnight Oud to arcydzieło. Bogaty, głęboki, długo utrzymujący się na skórze. Wart każdej złotówki.', 'is_approved' => true],
            ['user_id' => 5, 'product_id' => 9, 'rating' => 5, 'title' => 'Premium jakość', 'content' => 'Najlepszy oud jaki próbowałem. Idealnie wyważony - nie przytłacza, ale jest obecny. Klasa sama w sobie.', 'is_approved' => true],
            ['user_id' => 3, 'product_id' => 3, 'rating' => 4, 'title' => 'Piękny letni zapach', 'content' => 'Golden Mist jest idealny na lato. Owocowy i kwiatowy, bardzo kobiecy. Chciałbym kupić dla żony.', 'is_approved' => false],
        ];

        foreach ($reviews as $review) {
            Review::create($review);
        }
    }
}
