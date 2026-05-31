<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'Perfumy damskie',
            'slug' => 'perfumy-damskie',
            'description' => 'Odkryj kolekcję wyjątkowych perfum damskich. Eleganckie, zmysłowe i kwiatowe kompozycje zapachowe dla nowoczesnej kobiety.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Category::create([
            'name' => 'Perfumy męskie',
            'slug' => 'perfumy-meskie',
            'description' => 'Męskie zapachy pełne charakteru i siły. Drzewne, orientalne i aromatyczne kompozycje dla pewnych siebie mężczyzn.',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Category::create([
            'name' => 'Perfumy unisex',
            'slug' => 'perfumy-unisex',
            'description' => 'Zapachy bez granic płci. Unikalne kompozycje, które łączą elementy damskie i męskie w harmonijną całość.',
            'is_active' => true,
            'sort_order' => 3,
        ]);
    }
}
