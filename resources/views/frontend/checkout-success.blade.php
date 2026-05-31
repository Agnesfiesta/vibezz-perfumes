@extends('layouts.app')

@section('title', 'Zamówienie złożone - Vibezz Perfumes')

@section('content')
<div class="page-container py-12">
    <div class="max-w-2xl mx-auto text-center">
        <!-- Success Icon -->
        <div class="w-24 h-24 mx-auto mb-6 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
            <svg class="w-14 h-14 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 class="text-3xl font-display font-bold text-gray-900 dark:text-white mb-4">Dziękujemy za zamówienie!</h1>
        <p class="text-lg text-gray-600 dark:text-gray-400 mb-2">Twoje zamówienie zostało pomyślnie złożone.</p>

        <!-- Order Number -->
        <div class="inline-flex items-center gap-2 bg-gray-100 dark:bg-gray-800 px-6 py-3 rounded-xl mt-4 mb-8">
            <span class="text-sm text-gray-600 dark:text-gray-400">Numer zamówienia:</span>
            <span class="text-lg font-bold text-primary-600">{{ $order->order_number }}</span>
        </div>

        <!-- Order Summary Card -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700 text-left mb-8">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Podsumowanie zamówienia</h2>

            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400">Data zamówienia</span>
                    <span class="text-gray-900 dark:text-white">{{ $order->created_at->format('d.m.Y, H:i') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400">Metoda dostawy</span>
                    <span class="text-gray-900 dark:text-white">{{ $order->shipping_method_label }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400">Metoda płatności</span>
                    <span class="text-gray-900 dark:text-white">{{ $order->payment_method_label }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400">Adres dostawy</span>
                    <span class="text-gray-900 dark:text-white text-right">{{ $order->address }}, {{ $order->postal_code }} {{ $order->city }}</span>
                </div>

                <div class="pt-3 border-t border-gray-200 dark:border-gray-700">
                    <!-- Order Items -->
                    @foreach($order->items as $item)
                        <div class="flex justify-between text-sm py-2">
                            <span class="text-gray-700 dark:text-gray-300">{{ $item->product_name }} x{{ $item->quantity }}</span>
                            <span class="text-gray-900 dark:text-white font-medium">{{ number_format($item->price * $item->quantity, 2, ',', ' ') }} zł</span>
                        </div>
                    @endforeach
                </div>

                <div class="pt-3 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-400">Dostawa</span>
                        <span class="text-gray-900 dark:text-white">{{ number_format($order->shipping_cost, 2, ',', ' ') }} zł</span>
                    </div>
                    @if($order->discount > 0)
                        <div class="flex justify-between text-sm mt-1">
                            <span class="text-green-600">Rabat</span>
                            <span class="text-green-600">-{{ number_format($order->discount, 2, ',', ' ') }} zł</span>
                        </div>
                    @endif
                    <div class="flex justify-between mt-3 pt-3 border-t border-gray-200 dark:border-gray-700">
                        <span class="font-semibold text-gray-900 dark:text-white">Razem</span>
                        <span class="text-xl font-bold text-primary-600">{{ number_format($order->total, 2, ',', ' ') }} zł</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Message -->
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-4 mb-8">
            <p class="text-sm text-blue-700 dark:text-blue-400">
                Potwierdzenie zamówienia zostało wysłane na adres <strong>{{ $order->email }}</strong>.
                Śledź status zamówienia w panelu klienta.
            </p>
        </div>

        <!-- Action Links -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            @auth
                <a href="{{ route('account.orders') }}" class="btn-primary px-6 py-3 rounded-xl font-semibold">
                    Moje zamówienia
                </a>
            @endauth
            <a href="{{ route('shop.index') }}" class="px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-xl font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                Kontynuuj zakupy
            </a>
            <a href="{{ route('home') }}" class="text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400 hover:underline">
                Wróć na stronę główną
            </a>
        </div>
    </div>
</div>
@endsection
