@extends('layouts.app')

@section('title', 'O nas - Vibezz Perfumes')
@section('meta_description', 'Poznaj historię Vibezz Perfumes. Firma założona w Warszawie z pasji do perfumerii. Jakość, pasja i innowacja.')

@section('content')
<!-- Hero -->
<section class="bg-gradient-to-r from-primary-800 to-primary-900 py-16 md:py-20">
    <div class="page-container text-center">
        <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-4">O nas</h1>
        <p class="text-lg text-primary-200 max-w-2xl mx-auto">Poznaj historię Vibezz Perfumes i ludzi, którzy stoją za naszą marką.</p>
    </div>
</section>

<!-- Story Section -->
<section class="py-16 md:py-20">
    <div class="page-container">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl md:text-4xl font-display font-bold text-gray-900 dark:text-white mb-6">Nasza historia</h2>
                <div class="space-y-4 text-gray-600 dark:text-gray-400 leading-relaxed">
                    <p>
                        Vibezz Perfumes Sp. z o.o. to firma założona w Warszawie z prawdziwej pasji do świata perfumerii.
                        Od samego początku naszą misją było dostarczanie klientom najwyższej jakości kompozycji zapachowych,
                        które wyrażają ich indywidualność i styl.
                    </p>
                    <p>
                        Nasza przygoda z perfumami rozpoczęła się od fascynacji sztuką tworzenia zapachów. Zafascynowani
                        rzemiosłem perfumerów, postanowiliśmy stworzyć miejsce, gdzie każdy znajdzie swój idealny zapach
                        — niezależnie od okazji, nastroju czy pory roku.
                    </p>
                    <p>
                        Współpracujemy z renomowanymi domami perfumeryjnymi i niezależnymi twórcami, aby oferować
                        starannie wyselekcjonowaną kolekcję zapachów. Każdy produkt w naszym sklepie przechodzi
                        rygorystyczną weryfikację jakości i autentyczności.
                    </p>
                </div>
            </div>
            <div class="relative">
                <div class="bg-gradient-to-br from-primary-100 to-primary-200 dark:from-primary-900 dark:to-primary-800 rounded-2xl p-12 flex items-center justify-center aspect-square max-w-md mx-auto">
                    <svg class="w-32 h-32 text-primary-400 dark:text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Values Section -->
<section class="py-16 md:py-20 bg-gray-50 dark:bg-gray-800/50">
    <div class="page-container">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-display font-bold text-gray-900 dark:text-white mb-4">Nasze wartości</h2>
            <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Trzy filary, na których budujemy naszą markę każdego dnia.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Jakość -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 text-center shadow-md hover:shadow-xl transition-shadow">
                <div class="w-16 h-16 bg-primary-100 dark:bg-primary-900 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Jakość</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                    Oferujemy wyłącznie oryginalne perfumy od sprawdzonych dostawców. Każdy produkt jest weryfikowany pod kątem autentyczności i świeżości.
                </p>
            </div>

            <!-- Pasja -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 text-center shadow-md hover:shadow-xl transition-shadow">
                <div class="w-16 h-16 bg-primary-100 dark:bg-primary-900 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Pasja</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                    Perfumy to nasza miłość. Każdy członek naszego zespołu dzieli fascynację światem zapachów i chętnie doradza klientom w wyborze idealnego zapachu.
                </p>
            </div>

            <!-- Innowacja -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 text-center shadow-md hover:shadow-xl transition-shadow">
                <div class="w-16 h-16 bg-primary-100 dark:bg-primary-900 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Innowacja</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                    Stale poszukujemy nowych, wyjątkowych zapachów i rozwijamy nasz sklep, aby zakupy były jak najbardziej komfortowe i inspirujące.
                </p>
            </div>
        </div>
    </div>
</section>


<!-- Team Section -->
<section class="py-16 md:py-20">
    <div class="page-container">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-display font-bold text-gray-900 dark:text-white mb-4">Nasz zespół</h2>
            <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Ludzie z pasją, którzy każdego dnia tworzą Vibezz Perfumes.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Team Member 1 -->
            <div class="text-center">
                <div class="w-32 h-32 bg-gradient-to-br from-primary-200 to-primary-300 dark:from-primary-800 dark:to-primary-700 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <svg class="w-16 h-16 text-primary-500 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 dark:text-white">Anna Kowalska</h3>
                <p class="text-sm text-primary-600 dark:text-primary-400">Założycielka & CEO</p>
            </div>
            <!-- Team Member 2 -->
            <div class="text-center">
                <div class="w-32 h-32 bg-gradient-to-br from-primary-200 to-primary-300 dark:from-primary-800 dark:to-primary-700 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <svg class="w-16 h-16 text-primary-500 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 dark:text-white">Marcin Wiśniewski</h3>
                <p class="text-sm text-primary-600 dark:text-primary-400">Dyrektor ds. zakupów</p>
            </div>
            <!-- Team Member 3 -->
            <div class="text-center">
                <div class="w-32 h-32 bg-gradient-to-br from-primary-200 to-primary-300 dark:from-primary-800 dark:to-primary-700 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <svg class="w-16 h-16 text-primary-500 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 dark:text-white">Katarzyna Nowak</h3>
                <p class="text-sm text-primary-600 dark:text-primary-400">Ekspert ds. zapachów</p>
            </div>
            <!-- Team Member 4 -->
            <div class="text-center">
                <div class="w-32 h-32 bg-gradient-to-br from-primary-200 to-primary-300 dark:from-primary-800 dark:to-primary-700 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <svg class="w-16 h-16 text-primary-500 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 dark:text-white">Tomasz Zieliński</h3>
                <p class="text-sm text-primary-600 dark:text-primary-400">Obsługa klienta</p>
            </div>
        </div>
    </div>
</section>
@endsection
