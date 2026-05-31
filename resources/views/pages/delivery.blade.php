@extends('layouts.app')

@section('title', 'Dostawa i płatności - Vibezz Perfumes')
@section('meta_description', 'Informacje o dostawie i płatnościach w sklepie Vibezz Perfumes. Darmowa dostawa od 299 zł. Szybka wysyłka 1-3 dni.')

@section('content')
<!-- Hero -->
<section class="bg-gradient-to-r from-primary-800 to-primary-900 py-12">
    <div class="page-container text-center">
        <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-4">Dostawa i płatności</h1>
        <p class="text-primary-200">Szybka wysyłka i wygodne metody płatności</p>
    </div>
</section>

<!-- Content -->
<section class="py-12 md:py-16">
    <div class="page-container max-w-4xl">

        <!-- Free Shipping Banner -->
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/30 dark:to-emerald-900/30 border border-green-200 dark:border-green-800 rounded-2xl p-6 md:p-8 mb-10 text-center">
            <div class="flex flex-col md:flex-row items-center justify-center gap-4">
                <div class="w-14 h-14 bg-green-100 dark:bg-green-800 rounded-full flex items-center justify-center">
                    <svg class="w-7 h-7 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Darmowa dostawa od 299 zł!</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Zamów za min. 299 zł i nie płać za przesyłkę.</p>
                </div>
            </div>
        </div>

        <!-- Shipping Methods -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-8 md:p-10 mb-10">
            <h2 class="text-2xl font-display font-bold text-gray-900 dark:text-white mb-6">Metody dostawy</h2>

            <div class="space-y-4">
                <!-- InPost Paczkomat -->
                <div class="flex items-center justify-between p-4 border border-gray-200 dark:border-gray-700 rounded-xl hover:border-primary-300 dark:hover:border-primary-600 transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/50 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 dark:text-white">InPost Paczkomat</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Odbiór w wybranym Paczkomacie 24/7</p>
                        </div>
                    </div>
                    <span class="font-bold text-gray-900 dark:text-white text-lg">12,99 zł</span>
                </div>

                <!-- InPost Kurier -->
                <div class="flex items-center justify-between p-4 border border-gray-200 dark:border-gray-700 rounded-xl hover:border-primary-300 dark:hover:border-primary-600 transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/50 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 dark:text-white">InPost Kurier</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Dostawa kurierem pod wskazany adres</p>
                        </div>
                    </div>
                    <span class="font-bold text-gray-900 dark:text-white text-lg">16,99 zł</span>
                </div>


                <!-- DPD Kurier -->
                <div class="flex items-center justify-between p-4 border border-gray-200 dark:border-gray-700 rounded-xl hover:border-primary-300 dark:hover:border-primary-600 transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-red-100 dark:bg-red-900/50 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 dark:text-white">DPD Kurier</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Dostawa kurierem DPD pod wskazany adres</p>
                        </div>
                    </div>
                    <span class="font-bold text-gray-900 dark:text-white text-lg">14,99 zł</span>
                </div>

                <!-- Free Shipping -->
                <div class="flex items-center justify-between p-4 border-2 border-green-300 dark:border-green-700 rounded-xl bg-green-50 dark:bg-green-900/20">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-green-100 dark:bg-green-900/50 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-green-800 dark:text-green-300">Darmowa dostawa</h3>
                            <p class="text-sm text-green-600 dark:text-green-400">Przy zamówieniach powyżej 299 zł</p>
                        </div>
                    </div>
                    <span class="font-bold text-green-700 dark:text-green-300 text-lg">0,00 zł</span>
                </div>
            </div>

            <!-- Delivery Time -->
            <div class="mt-8 p-6 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Czas dostawy</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    Zamówienia realizujemy w ciągu <strong>1-3 dni roboczych</strong> od momentu potwierdzenia płatności.
                    Zamówienia złożone do godziny 14:00 w dni robocze są najczęściej wysyłane tego samego dnia.
                </p>
            </div>
        </div>


        <!-- Payment Methods -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-8 md:p-10">
            <h2 class="text-2xl font-display font-bold text-gray-900 dark:text-white mb-6">Metody płatności</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- BLIK -->
                <div class="flex items-center gap-4 p-4 border border-gray-200 dark:border-gray-700 rounded-xl">
                    <div class="w-12 h-12 bg-pink-100 dark:bg-pink-900/50 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-pink-600 dark:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white">BLIK</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Szybka płatność kodem BLIK</p>
                    </div>
                </div>

                <!-- Przelewy24 -->
                <div class="flex items-center gap-4 p-4 border border-gray-200 dark:border-gray-700 rounded-xl">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/50 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white">Przelewy24</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Szybki przelew online z Twojego banku</p>
                    </div>
                </div>

                <!-- Traditional Transfer -->
                <div class="flex items-center gap-4 p-4 border border-gray-200 dark:border-gray-700 rounded-xl">
                    <div class="w-12 h-12 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white">Przelew tradycyjny</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Przelew na rachunek bankowy sklepu</p>
                    </div>
                </div>

                <!-- Cash on Delivery -->
                <div class="flex items-center gap-4 p-4 border border-gray-200 dark:border-gray-700 rounded-xl">
                    <div class="w-12 h-12 bg-green-100 dark:bg-green-900/50 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white">Za pobraniem</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Płatność gotówką przy odbiorze (+5 zł)</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 p-6 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Bezpieczeństwo płatności</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    Wszystkie transakcje realizowane są za pośrednictwem certyfikowanych operatorów płatności.
                    Połączenie jest szyfrowane protokołem SSL, a Twoje dane finansowe nigdy nie są przechowywane na naszych serwerach.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
