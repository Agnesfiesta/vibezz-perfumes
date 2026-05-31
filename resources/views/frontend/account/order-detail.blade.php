@extends('layouts.app')

@section('title', 'Zamówienie ' . $order->order_number . ' - Vibezz Perfumes')

@section('content')
<div class="page-container py-8">
    <!-- Breadcrumbs -->
    <nav class="mb-6 text-sm text-gray-500 dark:text-gray-400">
        <a href="{{ route('home') }}" class="hover:text-primary-600">Strona główna</a>
        <span class="mx-2">/</span>
        <a href="{{ route('account.index') }}" class="hover:text-primary-600">Moje konto</a>
        <span class="mx-2">/</span>
        <a href="{{ route('account.orders') }}" class="hover:text-primary-600">Moje zamówienia</a>
        <span class="mx-2">/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ $order->order_number }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar -->
        <div class="lg:col-span-1">
            @include('frontend.account._sidebar')
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-3 space-y-6">
            <!-- Order Header -->
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-xl font-display font-bold text-gray-900 dark:text-white">Zamówienie {{ $order->order_number }}</h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Złożone {{ $order->created_at->format('d.m.Y, H:i') }}</p>
                    </div>
                    @php
                        $statusColors = [
                            'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400',
                            'processing' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
                            'shipped' => 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400',
                            'delivered' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
                            'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
                        ];
                        $statusLabels = [
                            'pending' => 'Oczekujące',
                            'processing' => 'W realizacji',
                            'shipped' => 'Wysłane',
                            'delivered' => 'Dostarczone',
                            'cancelled' => 'Anulowane',
                        ];
                    @endphp
                    <span class="inline-flex px-4 py-1.5 rounded-full text-sm font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }} self-start">
                        {{ $statusLabels[$order->status] ?? $order->status }}
                    </span>
                </div>
            </div>


            <!-- Order Items -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Zamówione produkty</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Produkt</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Cena</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ilość</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Suma</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product_name }}" class="w-12 h-12 object-cover rounded-lg">
                                            @else
                                                <div class="w-12 h-12 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                </div>
                                            @endif
                                            <div>
                                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $item->product_name }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400 text-center">{{ number_format($item->price, 2, ',', ' ') }} zł</td>
                                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400 text-center">{{ $item->quantity }}</td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white text-right">{{ number_format($item->price * $item->quantity, 2, ',', ' ') }} zł</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>


            <!-- Order Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Shipping Info -->
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Dane dostawy</h3>
                    <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                        <p class="font-medium text-gray-900 dark:text-white">{{ $order->name }}</p>
                        <p>{{ $order->address }}</p>
                        <p>{{ $order->postal_code }} {{ $order->city }}</p>
                        <p>{{ $order->phone }}</p>
                        <p>{{ $order->email }}</p>
                        <div class="pt-3 mt-3 border-t border-gray-200 dark:border-gray-700">
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Metoda dostawy</p>
                            <p class="text-gray-900 dark:text-white font-medium">{{ $order->shipping_method_label ?? $order->shipping_method }}</p>
                        </div>
                    </div>
                </div>

                <!-- Payment & Summary -->
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Podsumowanie płatności</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Metoda płatności</span>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $order->payment_method_label ?? $order->payment_method }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Produkty</span>
                            <span class="text-gray-900 dark:text-white">{{ number_format($order->subtotal, 2, ',', ' ') }} zł</span>
                        </div>
                        @if($order->discount > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-green-600">Rabat</span>
                                <span class="text-green-600">-{{ number_format($order->discount, 2, ',', ' ') }} zł</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Dostawa</span>
                            <span class="text-gray-900 dark:text-white">{{ number_format($order->shipping_cost, 2, ',', ' ') }} zł</span>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-gray-200 dark:border-gray-700">
                            <span class="font-semibold text-gray-900 dark:text-white">Razem</span>
                            <span class="text-lg font-bold text-primary-600">{{ number_format($order->total, 2, ',', ' ') }} zł</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Back Link -->
            <div>
                <a href="{{ route('account.orders') }}" class="inline-flex items-center gap-2 text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400 font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Wróć do listy zamówień
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
