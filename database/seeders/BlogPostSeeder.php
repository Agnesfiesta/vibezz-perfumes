<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        BlogPost::create([
            'title' => 'Jak wybrać perfumy na prezent? Kompletny poradnik',
            'slug' => 'jak-wybrac-perfumy-na-prezent',
            'excerpt' => 'Wybór perfum na prezent może być wyzwaniem. Poznaj nasze sprawdzone wskazówki.',
            'content' => '<h2>Wybór idealnych perfum na prezent</h2>
<p>Perfumy to jeden z najbardziej osobistych i luksusowych prezentów. Poznaj zasady.</p>
<h3>1. Poznaj preferencje obdarowywanej osoby</h3>
<p>Zwróć uwagę na zapachy, które ta osoba już nosi. Czy preferuje świeże, kwiatowe, czy może orientalne kompozycje?</p>
<h3>2. Wybierz odpowiednią porę roku</h3>
<p>Lżejsze, świeże zapachy sprawdzą się w lecie, a cieplejsze, orientalne - w chłodniejszych miesiącach.</p>
<h3>3. Rozważ uniwersalne kompozycje</h3>
<p>Jeśli nie jesteś pewien preferencji, wybierz zapach unisex o zrównoważonej kompozycji, jak nasz Ocean Breeze lub Zen Garden.</p>
<h3>4. Zwróć uwagę na opakowanie</h3>
<p>Piękne opakowanie to połowa sukcesu prezentu. Wszystkie nasze perfumy pakujemy w eleganckie pudełka.</p>
<h3>5. Dołącz próbkę</h3>
<p>Jeśli obawiasz się, że zapach nie przypadnie do gustu, wybierz mniejszy rozmiar lub poproś o dołączenie próbek innych zapachów.</p>',
            'image' => 'blog/perfumy-na-prezent.jpg',
            'category' => 'poradniki',
            'author' => 'Vibezz Perfumes',
            'is_published' => true,
            'published_at' => '2024-01-10 10:00:00',
        ]);

        BlogPost::create([
            'title' => 'Trendy zapachowe 2024 - co będziemy nosić?',
            'slug' => 'trendy-zapachowe-2024',
            'excerpt' => 'Poznaj najgorętsze trendy zapachowe na 2024 rok.',
            'content' => '<h2>Trendy zapachowe 2024</h2>
<p>Rok 2024 to powrót do natury i minimalizmu w perfumerii.</p>
<h3>Zielone i aromatyczne zapachy</h3>
<p>Trendem numer jeden są zapachy inspirowane naturą. Zielona herbata, bambus, mchy - te nuty dominują w nowych kolekcjach. Nasz Zen Garden idealnie wpisuje się w ten trend.</p>
<h3>Oud w nowoczesnym wydaniu</h3>
<p>Oud nie odchodzi - ewoluuje. Nowoczesne interpretacje łączą ten szlachetny składnik z lekkimi, świeżymi nutami, tworząc bardziej przystępne kompozycje.</p>
<h3>Personalizacja zapachu</h3>
<p>Coraz więcej osób szuka zapachów unikalnych, które staną się ich wizytówką. Niszowe perfumerie, takie jak Vibezz, odpowiadają na tę potrzebę.</p>
<h3>Zrównoważona perfumeria</h3>
<p>Ekologiczne opakowania i naturalne składniki to nie moda, ale konieczność. W Vibezz stawiamy na odpowiedzialne podejście do produkcji.</p>',
            'image' => 'blog/trendy-2024.jpg',
            'category' => 'trendy',
            'author' => 'Vibezz Perfumes',
            'is_published' => true,
            'published_at' => '2024-01-20 12:00:00',
        ]);

        BlogPost::create([
            'title' => 'Jak przedłużyć trwałość perfum? 7 sprawdzonych trików',
            'slug' => 'jak-przedluzyc-trwalosc-perfum',
            'excerpt' => '7 prostych sposobów na dłuższe utrzymanie zapachu.',
            'content' => '<h2>7 trików na dłuższą trwałość perfum</h2>
<h3>1. Nawilżaj skórę</h3>
<p>Perfumy lepiej trzymają się na nawilżonej skórze. Nałóż bezzapachowy balsam przed aplikacją perfum.</p>
<h3>2. Aplikuj na punkty pulsacyjne</h3>
<p>Nadgarstki, szyja, za uszami, zgięcie łokci - ciepło ciała pomoże rozwinąć zapach.</p>
<h3>3. Nie pocieraj nadgarstków</h3>
<p>To popularny błąd! Pocieranie rozbija cząsteczki zapachu i skraca jego trwałość.</p>
<h3>4. Spryskaj ubranie</h3>
<p>Tkaniny utrzymują zapach znacznie dłużej niż skóra. Spryskaj szalik lub wewnętrzną stronę marynarki.</p>
<h3>5. Przechowuj prawidłowo</h3>
<p>Trzymaj perfumy z dala od słońca i wysokich temperatur. Idealne miejsce to ciemna szuflada w sypialni.</p>
<h3>6. Warstwuj zapachy</h3>
<p>Użyj żelu pod prysznic i balsamu o tym samym zapachu jako bazy pod perfumy.</p>
<h3>7. Wybierz wyższe stężenie</h3>
<p>Eau de Parfum (EDP) trwa dłużej niż Eau de Toilette (EDT). Nasze perfumy to koncentracja EDP.</p>',
            'image' => 'blog/trwalosc-perfum.jpg',
            'category' => 'poradniki',
            'author' => 'Vibezz Perfumes',
            'is_published' => true,
            'published_at' => '2024-01-28 14:00:00',
        ]);
    }
}
