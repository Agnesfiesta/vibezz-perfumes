@extends('layouts.app')

@section('title', 'FAQ - Najczęściej zadawane pytania - Vibezz Perfumes')
@section('meta_description', 'Odpowiedzi na najczęściej zadawane pytania dotyczące zakupów w sklepie Vibezz Perfumes.')

@section('content')
<!-- Hero -->
<section class="bg-gradient-to-r from-primary-800 to-primary-900 py-12">
    <div class="page-container text-center">
        <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-4">FAQ</h1>
        <p class="text-primary-200">Najczęściej zadawane pytania i odpowiedzi</p>
    </div>
</section>

<!-- FAQ Content -->
<section class="py-12 md:py-16">
    <div class="page-container max-w-3xl">
        <div class="space-y-4" x-data="{ active: null }">

            <!-- Question 1 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <button @click="active = active === 1 ? null : 1" class="w-full flex items-center justify-between p-6 text-left focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-inset">
                    <span class="font-semibold text-gray-900 dark:text-white pr-4">Jaki jest czas realizacji zamówienia?</span>
                    <svg class="w-5 h-5 text-gray-500 flex-shrink-0 transition-transform duration-200" :class="{ 'rotate-180': active === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 1" x-collapse>
                    <div class="px-6 pb-6 text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        Zamówienia realizujemy w ciągu 1-3 dni roboczych od momentu potwierdzenia płatności. Zamówienia złożone do godziny 14:00 w dni robocze są najczęściej wysyłane tego samego dnia. Czas dostawy przez kuriera to zazwyczaj 1-2 dni robocze od momentu nadania paczki.
                    </div>
                </div>
            </div>

            <!-- Question 2 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <button @click="active = active === 2 ? null : 2" class="w-full flex items-center justify-between p-6 text-left focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-inset">
                    <span class="font-semibold text-gray-900 dark:text-white pr-4">Od jakiej kwoty jest darmowa dostawa?</span>
                    <svg class="w-5 h-5 text-gray-500 flex-shrink-0 transition-transform duration-200" :class="{ 'rotate-180': active === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 2" x-collapse>
                    <div class="px-6 pb-6 text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        Darmowa dostawa przysługuje przy zamówieniach o wartości powyżej 299 zł. Dotyczy to wszystkich dostępnych metod dostawy — InPost Paczkomat, InPost Kurier oraz DPD Kurier. Kwota jest liczona od wartości produktów po ewentualnych rabatach.
                    </div>
                </div>
            </div>


            <!-- Question 3 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <button @click="active = active === 3 ? null : 3" class="w-full flex items-center justify-between p-6 text-left focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-inset">
                    <span class="font-semibold text-gray-900 dark:text-white pr-4">Jak mogę zwrócić zakupiony produkt?</span>
                    <svg class="w-5 h-5 text-gray-500 flex-shrink-0 transition-transform duration-200" :class="{ 'rotate-180': active === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 3" x-collapse>
                    <div class="px-6 pb-6 text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        Masz 14 dni od daty otrzymania przesyłki na odstąpienie od umowy bez podania przyczyny. Produkt musi być nieużywany, w oryginalnym opakowaniu z nienaruszoną folią zabezpieczającą. Wyślij oświadczenie o odstąpieniu na adres kontakt@vibezz-perfumes.pl, a następnie odeślij produkt na nasz adres. Szczegóły znajdziesz na stronie <a href="{{ route('pages.returns') }}" class="text-primary-600 hover:underline">Zwroty i reklamacje</a>.
                    </div>
                </div>
            </div>

            <!-- Question 4 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <button @click="active = active === 4 ? null : 4" class="w-full flex items-center justify-between p-6 text-left focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-inset">
                    <span class="font-semibold text-gray-900 dark:text-white pr-4">Jakie metody płatności są dostępne?</span>
                    <svg class="w-5 h-5 text-gray-500 flex-shrink-0 transition-transform duration-200" :class="{ 'rotate-180': active === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 4" x-collapse>
                    <div class="px-6 pb-6 text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        Akceptujemy następujące metody płatności: BLIK, Przelewy24 (szybki przelew online z ponad 30 banków), przelew tradycyjny na rachunek bankowy oraz płatność za pobraniem (gotówką przy odbiorze przesyłki, dodatkowa opłata 5 zł). Wszystkie transakcje online są zabezpieczone certyfikatem SSL.
                    </div>
                </div>
            </div>

            <!-- Question 5 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <button @click="active = active === 5 ? null : 5" class="w-full flex items-center justify-between p-6 text-left focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-inset">
                    <span class="font-semibold text-gray-900 dark:text-white pr-4">Jak mogę śledzić swoją przesyłkę?</span>
                    <svg class="w-5 h-5 text-gray-500 flex-shrink-0 transition-transform duration-200" :class="{ 'rotate-180': active === 5 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 5" x-collapse>
                    <div class="px-6 pb-6 text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        Po nadaniu paczki otrzymasz e-mail z numerem śledzenia przesyłki. Możesz użyć tego numeru na stronie przewoźnika (InPost lub DPD), aby sprawdzić aktualny status dostawy. Numer śledzenia znajdziesz również w swoim panelu klienta w zakładce "Moje zamówienia".
                    </div>
                </div>
            </div>

            <!-- Question 6 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <button @click="active = active === 6 ? null : 6" class="w-full flex items-center justify-between p-6 text-left focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-inset">
                    <span class="font-semibold text-gray-900 dark:text-white pr-4">Czy realizujecie wysyłki zagraniczne?</span>
                    <svg class="w-5 h-5 text-gray-500 flex-shrink-0 transition-transform duration-200" :class="{ 'rotate-180': active === 6 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 6" x-collapse>
                    <div class="px-6 pb-6 text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        Obecnie realizujemy wysyłki wyłącznie na terytorium Polski. Planujemy rozszerzyć dostawę o kraje Unii Europejskiej w najbliższej przyszłości. Jeśli jesteś zainteresowany zamówieniem z zagranicy, skontaktuj się z nami — postaramy się znaleźć indywidualne rozwiązanie.
                    </div>
                </div>
            </div>


            <!-- Question 7 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <button @click="active = active === 7 ? null : 7" class="w-full flex items-center justify-between p-6 text-left focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-inset">
                    <span class="font-semibold text-gray-900 dark:text-white pr-4">Czy oferujecie pakowanie na prezent?</span>
                    <svg class="w-5 h-5 text-gray-500 flex-shrink-0 transition-transform duration-200" :class="{ 'rotate-180': active === 7 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 7" x-collapse>
                    <div class="px-6 pb-6 text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        Tak! Oferujemy eleganckie pakowanie na prezent. Podczas składania zamówienia możesz wybrać opcję "Pakowanie na prezent" — produkt zostanie zapakowany w ozdobne pudełko z satynową wstążką i dołączoną karteczką z dedykacją. Koszt pakowania prezentowego to 9,99 zł.
                    </div>
                </div>
            </div>

            <!-- Question 8 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <button @click="active = active === 8 ? null : 8" class="w-full flex items-center justify-between p-6 text-left focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-inset">
                    <span class="font-semibold text-gray-900 dark:text-white pr-4">Czy mogę zamówić próbki perfum?</span>
                    <svg class="w-5 h-5 text-gray-500 flex-shrink-0 transition-transform duration-200" :class="{ 'rotate-180': active === 8 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 8" x-collapse>
                    <div class="px-6 pb-6 text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        Tak, w naszej ofercie znajdziesz próbki (samples) wielu perfum w formatach 1-2 ml. To świetny sposób, aby przetestować zapach przed zakupem pełnowymiarowego flakonu. Próbki znajdziesz w kategorii "Próbki" lub przy konkretnych produktach, jeśli są dostępne.
                    </div>
                </div>
            </div>

            <!-- Question 9 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <button @click="active = active === 9 ? null : 9" class="w-full flex items-center justify-between p-6 text-left focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-inset">
                    <span class="font-semibold text-gray-900 dark:text-white pr-4">Czy oferujecie zakupy hurtowe?</span>
                    <svg class="w-5 h-5 text-gray-500 flex-shrink-0 transition-transform duration-200" :class="{ 'rotate-180': active === 9 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 9" x-collapse>
                    <div class="px-6 pb-6 text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        Tak, oferujemy specjalne warunki dla klientów hurtowych, firm i drogerii. Jeśli jesteś zainteresowany współpracą B2B, skontaktuj się z nami pod adresem hurt@vibezz-perfumes.pl lub telefonicznie pod numerem +48 22 123 45 67. Przygotujemy indywidualną ofertę dopasowaną do Twoich potrzeb.
                    </div>
                </div>
            </div>

            <!-- Question 10 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <button @click="active = active === 10 ? null : 10" class="w-full flex items-center justify-between p-6 text-left focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-inset">
                    <span class="font-semibold text-gray-900 dark:text-white pr-4">Czy perfumy w waszym sklepie są oryginalne?</span>
                    <svg class="w-5 h-5 text-gray-500 flex-shrink-0 transition-transform duration-200" :class="{ 'rotate-180': active === 10 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 10" x-collapse>
                    <div class="px-6 pb-6 text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        Gwarantujemy 100% oryginalność wszystkich produktów w naszym sklepie. Współpracujemy wyłącznie z autoryzowanymi dystrybutorami i renomowanymi domami perfumeryjnymi. Każdy produkt posiada kod partii (batch code), który pozwala zweryfikować jego autentyczność. Jeśli masz jakiekolwiek wątpliwości, skontaktuj się z nami — chętnie potwierdzimy pochodzenie zakupionego produktu.
                    </div>
                </div>
            </div>

        </div>

        <!-- Still have questions? -->
        <div class="mt-12 text-center bg-white dark:bg-gray-800 rounded-2xl shadow-md p-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Nie znalazłeś odpowiedzi?</h2>
            <p class="text-gray-600 dark:text-gray-400 mb-6">Skontaktuj się z nami — odpowiemy na każde pytanie!</p>
            <a href="{{ route('pages.contact') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                Napisz do nas
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>
@endsection
