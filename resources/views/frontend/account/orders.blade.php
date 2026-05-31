@extends('layouts.app')

@section('title', 'Moje zamówienia - Vibezz Perfumes')

@section('content')
<div class="page-container py-8">
    <!-- Breadcrumbs -->
    <nav class="mb-6 text-sm text-gray-500 dark:text-gray-400">
        <a href="{{ route('home') }}" class="hover:text-primary-600">Strona główna</a>
        <span class="mx-2">/</span>
        <a href="{{ route('account.index') }}" class="hover:text-primary-600">Moje konto</a>
        <span class="mx-2">/</span>
        <span class="text-gray-700 dark:text-gray-300">Moje zamówienia</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar -->
        <div class="lg:col-span-1">
            @include('frontend.account._sidebar')
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-3">
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h1 class="text-xl font-display font-bold text-gray-900 dark:text-white">Moje zamówienia</h1>
                </div>

                @if($orders->count() > 0)
                    <!-- Mobile Cards -->
                    <div class="md:hidden divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($orders as $order)
                            <a href="{{ route('account.orders.show', $order) }}" class="block p-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-sm font-medium text-primary-600">{{ $order->order_number }}</span>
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
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $statusLabels[$order->status] ?? $order->status }}
                                    </span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">{{ $order->created_at->format('d.m.Y') }}</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ number_format($order->total, 2, ',', ' ') }} zł</span>
                                </div>
                            </a>
                        @endforeach
                    </div>


                    <!-- Desktop Table -->
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-700/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nr zamówienia</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Data</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Produkty</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kwota</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Akcje</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($orders as $order)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium text-primary-600 dark:text-primary-400">{{ $order->order_number }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $order->created_at->format('d.m.Y') }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $order->items_count ?? $order->items->count() }} szt.</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                                {{ $statusLabels[$order->status] ?? $order->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white text-right">{{ number_format($order->total, 2, ',', ' ') }} zł</td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('account.orders.show', $order) }}" class="text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400 font-medium">
                                                Szczegóły
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($orders->hasPages())
                        <div class="p-6 border-t border-gray-200 dark:border-gray-700">
                            {{ $orders->links() }}
                        </div>
                    @endif
                @else
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Brak zamówień</h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-4">Nie złożyłeś jeszcze żadnego zamówienia.</p>
                        <a href="{{ route('shop.index') }}" class="btn-primary px-6 py-2.5 rounded-lg inline-block">Przejdź do sklepu</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
