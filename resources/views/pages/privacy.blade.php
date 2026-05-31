@extends('layouts.app')

@section('title', 'Polityka prywatności - Vibezz Perfumes')
@section('meta_description', 'Polityka prywatności sklepu Vibezz Perfumes. Informacje o przetwarzaniu danych osobowych zgodnie z RODO.')

@section('content')
<!-- Hero -->
<section class="bg-gradient-to-r from-primary-800 to-primary-900 py-12">
    <div class="page-container text-center">
        <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-4">Polityka prywatności</h1>
        <p class="text-primary-200">Informacje o przetwarzaniu danych osobowych zgodnie z RODO</p>
    </div>
</section>

<!-- Content -->
<section class="py-12 md:py-16">
    <div class="page-container max-w-4xl">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-8 md:p-12">
            <div class="prose prose-gray dark:prose-invert max-w-none prose-headings:font-display">

                <h2>1. Administrator danych</h2>
                <p>Administratorem Pani/Pana danych osobowych jest:</p>
                <p>
                    <strong>Vibezz Perfumes Sp. z o.o.</strong><br>
                    ul. Kwiatowa 15<br>
                    00-001 Warszawa<br>
                    NIP: 5250000000<br>
                    E-mail: kontakt@vibezz-perfumes.pl<br>
                    Telefon: +48 22 123 45 67
                </p>
                <p>W sprawach dotyczących ochrony danych osobowych można kontaktować się pod adresem e-mail: dane@vibezz-perfumes.pl.</p>

                <h2>2. Cel przetwarzania danych</h2>
                <p>Pani/Pana dane osobowe przetwarzane są w następujących celach:</p>
                <ul>
                    <li>Realizacja zamówień złożonych w sklepie internetowym (imię, nazwisko, adres dostawy, e-mail, telefon)</li>
                    <li>Obsługa konta klienta w sklepie internetowym</li>
                    <li>Obsługa zapytań i reklamacji przesłanych drogą elektroniczną lub telefonicznie</li>
                    <li>Realizacja obowiązków prawnych ciążących na Administratorze (np. prowadzenie dokumentacji podatkowej)</li>
                    <li>Marketing bezpośredni własnych produktów i usług (newsletter) — wyłącznie za zgodą Klienta</li>
                    <li>Analiza statystyczna ruchu na stronie internetowej</li>
                    <li>Dochodzenie lub obrona przed roszczeniami</li>
                </ul>

                <h2>3. Podstawy prawne przetwarzania</h2>
                <p>Dane osobowe przetwarzane są na podstawie:</p>
                <ul>
                    <li><strong>Art. 6 ust. 1 lit. b RODO</strong> — przetwarzanie jest niezbędne do wykonania umowy (realizacja zamówienia, obsługa konta)</li>
                    <li><strong>Art. 6 ust. 1 lit. c RODO</strong> — przetwarzanie jest niezbędne do wypełnienia obowiązku prawnego (dokumentacja księgowa i podatkowa)</li>
                    <li><strong>Art. 6 ust. 1 lit. a RODO</strong> — osoba, której dane dotyczą, wyraziła zgodę na przetwarzanie (newsletter, marketing)</li>
                    <li><strong>Art. 6 ust. 1 lit. f RODO</strong> — przetwarzanie jest niezbędne do celów wynikających z prawnie uzasadnionych interesów Administratora (analityka, dochodzenie roszczeń)</li>
                </ul>


                <h2>4. Odbiorcy danych</h2>
                <p>Pani/Pana dane osobowe mogą być przekazywane następującym kategoriom odbiorców:</p>
                <ul>
                    <li>Firmy kurierskie i operatorzy pocztowi (InPost, DPD) — w celu realizacji dostawy</li>
                    <li>Operatorzy płatności (Przelewy24) — w celu obsługi transakcji</li>
                    <li>Dostawcy usług IT (hosting, systemy e-mail) — w celu zapewnienia funkcjonowania sklepu</li>
                    <li>Biuro rachunkowe — w celu prowadzenia dokumentacji księgowej</li>
                    <li>Organy państwowe (np. urząd skarbowy) — w przypadkach przewidzianych przepisami prawa</li>
                </ul>
                <p>Dane osobowe nie są przekazywane do państw trzecich ani organizacji międzynarodowych.</p>

                <h2>5. Prawa osób, których dane dotyczą</h2>
                <p>W związku z przetwarzaniem danych osobowych przysługują Pani/Panu następujące prawa:</p>
                <ul>
                    <li><strong>Prawo dostępu</strong> — prawo do uzyskania informacji o przetwarzanych danych oraz kopii danych</li>
                    <li><strong>Prawo do sprostowania</strong> — prawo do żądania poprawienia nieprawidłowych lub uzupełnienia niekompletnych danych</li>
                    <li><strong>Prawo do usunięcia</strong> — prawo do żądania usunięcia danych ("prawo do bycia zapomnianym")</li>
                    <li><strong>Prawo do ograniczenia przetwarzania</strong> — prawo do żądania ograniczenia przetwarzania danych w określonych przypadkach</li>
                    <li><strong>Prawo do przenoszenia danych</strong> — prawo do otrzymania danych w ustrukturyzowanym formacie</li>
                    <li><strong>Prawo do sprzeciwu</strong> — prawo do wniesienia sprzeciwu wobec przetwarzania danych na podstawie prawnie uzasadnionego interesu</li>
                    <li><strong>Prawo do cofnięcia zgody</strong> — w przypadku przetwarzania na podstawie zgody, w dowolnym momencie bez wpływu na zgodność z prawem przetwarzania dokonanego przed cofnięciem</li>
                    <li><strong>Prawo do skargi</strong> — prawo do wniesienia skargi do Prezesa Urzędu Ochrony Danych Osobowych (ul. Stawki 2, 00-193 Warszawa)</li>
                </ul>

                <h2>6. Pliki cookies</h2>
                <p>Sklep internetowy wykorzystuje pliki cookies (ciasteczka) w celu zapewnienia prawidłowego funkcjonowania strony, personalizacji treści oraz analizy ruchu. Szczegółowe informacje dotyczące plików cookies znajdują się w <a href="{{ route('pages.cookies') }}">Polityce cookies</a>.</p>

                <h2>7. Okres przechowywania danych</h2>
                <p>Dane osobowe przechowywane są przez następujące okresy:</p>
                <ul>
                    <li><strong>Dane związane z zamówieniem</strong> — przez okres 5 lat od końca roku podatkowego, w którym dokonano transakcji (obowiązek podatkowy)</li>
                    <li><strong>Dane konta klienta</strong> — do momentu usunięcia konta przez Klienta lub do momentu wniesienia skutecznego sprzeciwu</li>
                    <li><strong>Dane przetwarzane na podstawie zgody</strong> — do momentu cofnięcia zgody</li>
                    <li><strong>Dane dotyczące reklamacji</strong> — przez okres 1 roku po zakończeniu procesu reklamacyjnego</li>
                    <li><strong>Dane w celach dochodzenia roszczeń</strong> — przez okres przedawnienia roszczeń (maksymalnie 6 lat)</li>
                </ul>
                <p>Po upływie okresów przechowywania dane są trwale usuwane lub anonimizowane.</p>

                <p class="text-sm text-gray-500 dark:text-gray-400 mt-8 pt-4 border-t border-gray-200 dark:border-gray-700">
                    Ostatnia aktualizacja: {{ date('d.m.Y') }}
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
