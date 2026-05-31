<!DOCTYPE html>
<html lang="pl" class="">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Vibezz Perfumes - Ekskluzywne perfumy online')</title>
    <meta name="description" content="@yield('meta_description', 'Odkryj unikalne kompozycje zapachowe Vibezz Perfumes. Perfumy damskie, męskie i unisex najwyższej jakości.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 dark:bg-gray-900 font-sans antialiased min-h-screen flex flex-col">

    <!-- Top Bar -->
    <div class="bg-primary-900 text-white text-sm py-2 hidden md:block">
        <div class="page-container flex justify-between items-center">
            <div class="flex items-center gap-4">
                <span>Darmowa dostawa od 299 zł</span>
                <span class="text-primary-300">|</span>
                <span>Zwroty do 14 dni</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="tel:+48221234567" class="hover:text-gold-400 transition">+48 22 123 45 67</a>
                <span class="text-primary-300">|</span>
                <a href="mailto:kontakt@vibezz-perfumes.pl" class="hover:text-gold-400 transition">kontakt@vibezz-perfumes.pl</a>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <header class="bg-white dark:bg-gray-800 shadow-sm sticky top-0 z-50" x-data="mobileMenu">
        <div class="page-container">
            <div class="flex items-center justify-between h-16 md:h-20">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="text-2xl md:text-3xl font-display font-bold text-primary-700 dark:text-primary-400">Vibezz</span>
                    <span class="text-xs uppercase tracking-widest text-gray-500 dark:text-gray-400 hidden sm:block">Perfumes</span>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden lg:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="nav-link">Strona główna</a>
                    <div class="relative group">
                        <a href="{{ route('shop.index') }}" class="nav-link flex items-center gap-1">
                            Sklep
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <div class="absolute top-full left-0 mt-2 w-56 bg-white dark:bg-gray-800 rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 border dark:border-gray-700">
                            <a href="{{ route('shop.index') }}" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm">Wszystkie perfumy</a>
                            <a href="{{ route('shop.category', 'perfumy-damskie') }}" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm">Perfumy damskie</a>
                            <a href="{{ route('shop.category', 'perfumy-meskie') }}" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm">Perfumy męskie</a>
                            <a href="{{ route('shop.category', 'perfumy-unisex') }}" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm">Perfumy unisex</a>
                        </div>
                    </div>
                    <a href="{{ route('blog.index') }}" class="nav-link">Blog</a>
                    <a href="{{ route('pages.about') }}" class="nav-link">O nas</a>
                    <a href="{{ route('pages.contact') }}" class="nav-link">Kontakt</a>
                </nav>

                <!-- Right Actions -->
                <div class="flex items-center gap-3 md:gap-4">
                    <!-- Search -->
                    <form action="{{ route('shop.search') }}" method="GET" class="hidden md:block relative">
                        <input type="text" name="q" placeholder="Szukaj perfum..." class="w-48 lg:w-56 pl-10 pr-4 py-2 text-sm border border-gray-200 dark:border-gray-600 rounded-full bg-gray-50 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </form>

                    <!-- Dark Mode -->
                    <button @click="$store.darkMode.toggle()" class="p-2 text-gray-500 hover:text-primary-600 dark:text-gray-400 dark:hover:text-primary-400 transition">
                        <svg x-show="!$store.darkMode.on" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        <svg x-show="$store.darkMode.on" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </button>

                    <!-- Account -->
                    @auth
                        <a href="{{ route('account.index') }}" class="p-2 text-gray-500 hover:text-primary-600 dark:text-gray-400 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="p-2 text-gray-500 hover:text-primary-600 dark:text-gray-400 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </a>
                    @endauth

                    <!-- Cart -->
                    @php $cartCount = count(session()->get('cart', [])); @endphp
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-500 hover:text-primary-600 dark:text-gray-400 transition" data-cart-count="{{ $cartCount }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-primary-600 text-white text-xs rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>

                    <!-- Mobile Menu Toggle -->
                    <button @click="toggle()" class="lg:hidden p-2 text-gray-500">
                        <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" x-transition class="lg:hidden bg-white dark:bg-gray-800 border-t dark:border-gray-700 pb-4">
            <div class="page-container py-4 space-y-3">
                <form action="{{ route('shop.search') }}" method="GET" class="mb-4">
                    <input type="text" name="q" placeholder="Szukaj perfum..." class="input-field">
                </form>
                <a href="{{ route('home') }}" class="block py-2 nav-link">Strona główna</a>
                <a href="{{ route('shop.index') }}" class="block py-2 nav-link">Sklep</a>
                <a href="{{ route('shop.category', 'perfumy-damskie') }}" class="block py-2 pl-4 text-sm text-gray-500">Perfumy damskie</a>
                <a href="{{ route('shop.category', 'perfumy-meskie') }}" class="block py-2 pl-4 text-sm text-gray-500">Perfumy męskie</a>
                <a href="{{ route('shop.category', 'perfumy-unisex') }}" class="block py-2 pl-4 text-sm text-gray-500">Perfumy unisex</a>
                <a href="{{ route('blog.index') }}" class="block py-2 nav-link">Blog</a>
                <a href="{{ route('pages.about') }}" class="block py-2 nav-link">O nas</a>
                <a href="{{ route('pages.contact') }}" class="block py-2 nav-link">Kontakt</a>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    @if(session('success'))
        <div x-data="flashMessage" x-show="show" x-transition class="fixed top-24 right-4 z-50 max-w-sm">
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg shadow-lg flex items-center gap-3">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <p class="text-sm">{{ session('success') }}</p>
                <button @click="show = false" class="ml-auto text-green-600 hover:text-green-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div x-data="flashMessage" x-show="show" x-transition class="fixed top-24 right-4 z-50 max-w-sm">
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg shadow-lg flex items-center gap-3">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                <p class="text-sm">{{ session('error') }}</p>
                <button @click="show = false" class="ml-auto text-red-600 hover:text-red-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 mt-16">
        <div class="page-container py-12 md:py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Brand -->
                <div>
                    <h3 class="text-2xl font-display font-bold text-white mb-4">Vibezz<span class="text-primary-400"> Perfumes</span></h3>
                    <p class="text-sm leading-relaxed mb-4">Ekskluzywne perfumy dla wymagających. Odkryj świat unikalnych kompozycji zapachowych.</p>
                    <div class="flex gap-4">
                        <a href="#" class="text-gray-400 hover:text-white transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Sklep</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('shop.index') }}" class="hover:text-white transition">Wszystkie perfumy</a></li>
                        <li><a href="{{ route('shop.category', 'perfumy-damskie') }}" class="hover:text-white transition">Perfumy damskie</a></li>
                        <li><a href="{{ route('shop.category', 'perfumy-meskie') }}" class="hover:text-white transition">Perfumy męskie</a></li>
                        <li><a href="{{ route('shop.category', 'perfumy-unisex') }}" class="hover:text-white transition">Perfumy unisex</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-white transition">Blog</a></li>
                    </ul>
                </div>

                <!-- Information -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Informacje</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('pages.about') }}" class="hover:text-white transition">O nas</a></li>
                        <li><a href="{{ route('pages.delivery') }}" class="hover:text-white transition">Dostawa i płatności</a></li>
                        <li><a href="{{ route('pages.returns') }}" class="hover:text-white transition">Zwroty i reklamacje</a></li>
                        <li><a href="{{ route('pages.terms') }}" class="hover:text-white transition">Regulamin</a></li>
                        <li><a href="{{ route('pages.privacy') }}" class="hover:text-white transition">Polityka prywatności</a></li>
                        <li><a href="{{ route('pages.cookies') }}" class="hover:text-white transition">Polityka cookies</a></li>
                        <li><a href="{{ route('pages.faq') }}" class="hover:text-white transition">FAQ</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Kontakt</h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Vibezz Perfumes Sp. z o.o.<br>ul. Kwiatowa 15<br>00-001 Warszawa</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:+48221234567" class="hover:text-white transition">+48 22 123 45 67</a>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:kontakt@vibezz-perfumes.pl" class="hover:text-white transition">kontakt@vibezz-perfumes.pl</a>
                        </li>
                        <li class="text-xs text-gray-500 mt-2">NIP: 5250000000</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Bottom Footer -->
        <div class="border-t border-gray-800 py-4">
            <div class="page-container flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
                <p>&copy; {{ date('Y') }} Vibezz Perfumes. Wszelkie prawa zastrzeżone.</p>
                <div class="flex items-center gap-4 mt-2 md:mt-0">
                    <span>Płatności:</span>
                    <span class="font-medium">BLIK</span>
                    <span class="font-medium">Przelewy24</span>
                    <span class="font-medium">Visa</span>
                    <span class="font-medium">Mastercard</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Cookie Banner -->
    @include('components.cookie-banner')

</body>
</html>
