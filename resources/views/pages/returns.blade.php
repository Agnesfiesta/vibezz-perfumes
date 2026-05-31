@extends('layouts.app')

@section('title', 'Zwroty i reklamacje - Vibezz Perfumes')
@section('meta_description', 'Informacje o zwrotach i reklamacjach w sklepie Vibezz Perfumes. 14-dniowe prawo zwrotu dla konsumentów.')

@section('content')
<!-- Hero -->
<section class="bg-gradient-to-r from-primary-800 to-primary-900 py-12">
    <div class="page-container text-center">
        <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-4">Zwroty i reklamacje</h1>
        <p class="text-primary-200">Proste zasady zwrotów i reklamacji w naszym sklepie</p>
    </div>
</section>

<!-- Content -->
<section class="py-12 md:py-16">
    <div class="page-container max-w-4xl">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-8 md:p-12">
            <div class="prose prose-gray dark:prose-invert max-w-none prose-headings:font-display">

                <h2>Prawo odstąpienia od umowy (zwrot)</h2>

                <div class="bg-primary-50 dark:bg-primary-900/30 border border-primary-200 dark:border-primary-800 rounded-xl p-6 not-prose mb-8">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-primary-100 dark:bg-primary-800 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 dark:text-white text-lg">14 dni na zwrot</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">Zgodnie z ustawą o prawach konsumenta z dnia 30 maja 2014 r. masz 14 dni kalendarzowych na odstąpienie od umowy bez podania przyczyny.</p>
                        </div>
                    </div>
                </div>

                <h3>Warunki zwrotu</h3>
                <ul>
                    <li>Prawo zwrotu przysługuje konsumentom (osobom fizycznym dokonującym zakupu niezwiązanego z działalnością gospodarczą).</li>
                    <li>Termin 14 dni liczony jest od dnia otrzymania przesyłki.</li>
                    <li>Produkt musi być nieużywany, w stanie nienaruszonym, z nienaruszoną folią ochronną i w oryginalnym opakowaniu.</li>
                    <li>Ze względów higienicznych zwrotowi nie podlegają perfumy, których opakowanie zostało otwarte (naruszona folia zabezpieczająca).</li>
                </ul>

                <h3>Jak dokonać zwrotu?</h3>
                <ol>
                    <li><strong>Poinformuj nas</strong> — wyślij oświadczenie o odstąpieniu od umowy na adres e-mail: kontakt@vibezz-perfumes.pl lub listownie na adres siedziby firmy. Możesz skorzystać z formularza zwrotu dołączonego do przesyłki.</li>
                    <li><strong>Zapakuj produkt</strong> — zabezpiecz produkt w oryginalnym opakowaniu, dołącz dowód zakupu (paragon lub fakturę).</li>
                    <li><strong>Wyślij przesyłkę</strong> — odeślij paczkę na adres:
                        <br><br>
                        <strong>Vibezz Perfumes Sp. z o.o.</strong><br>
                        ul. Kwiatowa 15<br>
                        00-001 Warszawa<br>
                        z dopiskiem: "ZWROT"
                    </li>
                    <li><strong>Oczekuj na zwrot pieniędzy</strong> — zwrot środków nastąpi w ciągu 14 dni od otrzymania przez nas zwróconego produktu.</li>
                </ol>

                <h3>Koszty zwrotu</h3>
                <p>Koszt odesłania produktu ponosi Klient. Zwracamy koszt produktu oraz koszt najtańszej dostępnej w sklepie metody dostawy.</p>


                <h2>Reklamacje</h2>
                <p>Jeśli otrzymałeś produkt wadliwy lub niezgodny z zamówieniem, przysługuje Ci prawo do reklamacji na podstawie przepisów o rękojmi.</p>

                <h3>Jak złożyć reklamację?</h3>
                <ol>
                    <li><strong>Skontaktuj się z nami</strong> — napisz na adres kontakt@vibezz-perfumes.pl, opisując problem i dołączając zdjęcia wadliwego produktu.</li>
                    <li><strong>Podaj dane</strong> — numer zamówienia, datę zakupu, opis wady oraz Twoje oczekiwanie (wymiana, naprawa, obniżenie ceny lub zwrot pieniędzy).</li>
                    <li><strong>Wyślij produkt</strong> — jeśli poprosimy o odesłanie produktu, wyślij go na adres siedziby firmy z dopiskiem "REKLAMACJA".</li>
                </ol>

                <h3>Terminy rozpatrzenia reklamacji</h3>
                <ul>
                    <li>Reklamacja zostanie rozpatrzona w terminie <strong>14 dni kalendarzowych</strong> od dnia jej otrzymania.</li>
                    <li>O decyzji poinformujemy Cię drogą e-mailową.</li>
                    <li>W przypadku uznania reklamacji, produkt zostanie wymieniony, naprawiony lub zwrócimy Ci pieniądze — zgodnie z Twoim żądaniem.</li>
                </ul>

                <h3>Zwrot pieniędzy</h3>
                <p>Zwrot środków realizujemy:</p>
                <ul>
                    <li>Tą samą metodą płatności, która została użyta przy zamówieniu</li>
                    <li>W terminie do 14 dni od zatwierdzenia zwrotu/reklamacji</li>
                    <li>Na wskazany rachunek bankowy (w przypadku płatności za pobraniem)</li>
                </ul>

                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-6 not-prose mt-8">
                    <h3 class="font-bold text-gray-900 dark:text-white mb-2">Masz pytania?</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Skontaktuj się z naszym działem obsługi klienta — pomożemy rozwiązać każdy problem.</p>
                    <a href="{{ route('pages.contact') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-lg transition">
                        Skontaktuj się z nami
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <p class="text-sm text-gray-500 dark:text-gray-400 mt-8 pt-4 border-t border-gray-200 dark:border-gray-700">
                    Ostatnia aktualizacja: {{ date('d.m.Y') }}
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
