@extends('layouts.app')

@section('title', 'Polityka cookies - Vibezz Perfumes')
@section('meta_description', 'Polityka cookies sklepu Vibezz Perfumes. Dowiedz się jakie pliki cookies wykorzystujemy i jak nimi zarządzać.')

@section('content')
<!-- Hero -->
<section class="bg-gradient-to-r from-primary-800 to-primary-900 py-12">
    <div class="page-container text-center">
        <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-4">Polityka cookies</h1>
        <p class="text-primary-200">Informacje o plikach cookies wykorzystywanych w naszym sklepie</p>
    </div>
</section>

<!-- Content -->
<section class="py-12 md:py-16">
    <div class="page-container max-w-4xl">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-8 md:p-12">
            <div class="prose prose-gray dark:prose-invert max-w-none prose-headings:font-display">

                <h2>1. Czym są pliki cookies?</h2>
                <p>
                    Pliki cookies (ciasteczka) to niewielkie pliki tekstowe zapisywane na urządzeniu użytkownika
                    (komputerze, telefonie, tablecie) podczas przeglądania stron internetowych. Służą one do
                    zapamiętywania preferencji użytkownika, zapewnienia prawidłowego działania strony oraz
                    zbierania informacji statystycznych o ruchu na stronie.
                </p>

                <h2>2. Rodzaje plików cookies</h2>
                <p>W naszym sklepie internetowym wykorzystujemy następujące rodzaje plików cookies:</p>

                <h3>a) Cookies niezbędne (konieczne)</h3>
                <p>
                    Są to pliki cookies niezbędne do prawidłowego funkcjonowania sklepu. Bez nich nie jest
                    możliwe korzystanie z podstawowych funkcji strony, takich jak:
                </p>
                <ul>
                    <li>Utrzymanie sesji użytkownika po zalogowaniu</li>
                    <li>Zapamiętywanie produktów w koszyku</li>
                    <li>Zapewnienie bezpieczeństwa transakcji (token CSRF)</li>
                    <li>Zapamiętanie preferencji dotyczących cookies</li>
                </ul>
                <p>Te cookies nie wymagają zgody użytkownika, ponieważ są niezbędne do świadczenia usługi.</p>

                <h3>b) Cookies analityczne (statystyczne)</h3>
                <p>
                    Pozwalają nam zrozumieć, w jaki sposób użytkownicy korzystają z naszego sklepu.
                    Zbierają informacje takie jak:
                </p>
                <ul>
                    <li>Liczba odwiedzin na stronie</li>
                    <li>Czas spędzony na stronie</li>
                    <li>Źródło ruchu (skąd użytkownik trafił na stronę)</li>
                    <li>Najczęściej odwiedzane podstrony</li>
                    <li>Informacje o urządzeniu i przeglądarce</li>
                </ul>
                <p>Dane zbierane przez cookies analityczne są anonimowe i służą wyłącznie do ulepszania naszego sklepu. Wykorzystujemy w tym celu Google Analytics.</p>

                <h3>c) Cookies marketingowe (reklamowe)</h3>
                <p>
                    Służą do wyświetlania spersonalizowanych reklam oraz mierzenia skuteczności kampanii
                    reklamowych. Mogą być wykorzystywane przez:
                </p>
                <ul>
                    <li>Facebook Pixel — do remarketingu i mierzenia konwersji z reklam na Facebooku</li>
                    <li>Google Ads — do remarketingu i śledzenia konwersji</li>
                </ul>
                <p>Cookies marketingowe instalowane są wyłącznie po wyrażeniu zgody przez użytkownika.</p>


                <h2>3. Zarządzanie plikami cookies</h2>
                <p>Użytkownik może samodzielnie zarządzać plikami cookies na kilka sposobów:</p>

                <h3>a) Ustawienia przeglądarki</h3>
                <p>Każda przeglądarka internetowa pozwala na zarządzanie plikami cookies. Można je blokować, usuwać lub ustawiać powiadomienia o ich zapisywaniu. Poniżej linki do instrukcji dla popularnych przeglądarek:</p>
                <ul>
                    <li>Google Chrome — Ustawienia → Prywatność i bezpieczeństwo → Pliki cookies</li>
                    <li>Mozilla Firefox — Ustawienia → Prywatność i bezpieczeństwo</li>
                    <li>Safari — Preferencje → Prywatność</li>
                    <li>Microsoft Edge — Ustawienia → Pliki cookie i uprawnienia witryn</li>
                </ul>

                <h3>b) Baner cookies na stronie</h3>
                <p>Przy pierwszej wizycie na naszej stronie wyświetlamy baner informujący o plikach cookies. Użytkownik może:</p>
                <ul>
                    <li>Zaakceptować wszystkie cookies</li>
                    <li>Odrzucić cookies opcjonalne (analityczne i marketingowe)</li>
                    <li>Dostosować ustawienia, wybierając konkretne kategorie cookies</li>
                </ul>

                <h3>c) Zmiana zgody</h3>
                <p>W dowolnym momencie użytkownik może zmienić swoje preferencje dotyczące cookies, korzystając z linku "Ustawienia cookies" dostępnego w stopce strony.</p>

                <h2>4. Konsekwencje wyłączenia cookies</h2>
                <p>
                    Wyłączenie plików cookies niezbędnych może spowodować nieprawidłowe działanie sklepu
                    (np. brak możliwości dodania produktów do koszyka lub zalogowania się). Wyłączenie cookies
                    analitycznych i marketingowych nie wpływa na funkcjonowanie sklepu, ale uniemożliwia
                    nam dostosowywanie oferty do potrzeb użytkowników.
                </p>

                <h2>5. Zmiany polityki cookies</h2>
                <p>
                    Administrator zastrzega sobie prawo do zmiany niniejszej Polityki cookies. O zmianach
                    użytkownicy zostaną poinformowani poprzez komunikat na stronie internetowej.
                </p>

                <p class="text-sm text-gray-500 dark:text-gray-400 mt-8 pt-4 border-t border-gray-200 dark:border-gray-700">
                    Ostatnia aktualizacja: {{ date('d.m.Y') }}
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
