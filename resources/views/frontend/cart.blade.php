@extends('layouts.app')

@section('title', 'Koszyk - Vibezz Perfumes')

@section('content')
<div class="page-container py-8">
    <!-- Breadcrumbs -->
    <nav class="mb-6 text-sm text-gray-500 dark:text-gray-400">
        <a href="{{ route('home') }}" class="hover:text-primary-600">Strona główna</a>
        <span class="mx-2">/</span>
        <span class="text-gray-700 dark:text-gray-300">Koszyk</span>
    </nav>

    <h1 class="text-2xl md:text-3xl font-display font-bold text-gray-900 dark:text-white mb-8">Twój koszyk</h1>

    @if(isset($cartItems) && count($cartItems) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-4">
                <!-- Desktop Table Header -->
                <div class="hidden md:grid grid-cols-12 gap-4 px-4 py-2 text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    <div class="col-span-6">Produkt</div>
                    <div class="col-span-2 text-center">Cena</div>
                    <div class="col-span-2 text-center">Ilość</div>
                    <div class="col-span-2 text-right">Suma</div>
                </div>

                @foreach($cartItems as $id => $item)
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
                        <div class="grid grid-cols-12 gap-4 items-center">
                            <!-- Product -->
                            <div class="col-span-12 md:col-span-6 flex items-center gap-4">
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-20 h-20 object-cover rounded-lg flex-shrink-0">
                                <div>
                                    <h3 class="font-medium text-gray-900 dark:text-white text-sm">{{ $item['name'] }}</h3>
                                    @if(isset($item['volume']))
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $item['volume'] }} ml</p>
                                    @endif
                                </div>
                            </div>


                            <!-- Price -->
                            <div class="col-span-4 md:col-span-2 text-center">
                                <span class="md:hidden text-xs text-gray-500 block">Cena:</span>
                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ number_format($item['price'], 2, ',', ' ') }} zł</span>
                            </div>

                            <!-- Quantity -->
                            <div class="col-span-4 md:col-span-2 flex justify-center">
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center">
                                    @csrf
                                    @method('PATCH')
                                    <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-lg">
                                        <button type="submit" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}" class="px-2 py-1 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-l-lg">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                                        </button>
                                        <span class="px-3 py-1 text-sm text-gray-900 dark:text-white min-w-[2rem] text-center">{{ $item['quantity'] }}</span>
                                        <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="px-2 py-1 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-r-lg">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Subtotal & Remove -->
                            <div class="col-span-4 md:col-span-2 flex items-center justify-end gap-3">
                                <span class="text-sm font-bold text-gray-900 dark:text-white">{{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} zł</span>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 text-gray-400 hover:text-red-500 transition" title="Usuń">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>


            <!-- Cart Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700 sticky top-24 space-y-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Podsumowanie</h2>

                    <!-- Coupon Code -->
                    <form action="{{ route('cart.coupon') }}" method="POST" class="space-y-2">
                        @csrf
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Kod rabatowy</label>
                        <div class="flex gap-2">
                            <input type="text" name="coupon_code" placeholder="Wpisz kod" value="{{ session('coupon_code', '') }}" class="input-field flex-1 text-sm">
                            <button type="submit" class="px-4 py-2 bg-gray-800 dark:bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 dark:hover:bg-gray-500 transition">
                                Zastosuj
                            </button>
                        </div>
                        @if(session('coupon_error'))
                            <p class="text-xs text-red-500">{{ session('coupon_error') }}</p>
                        @endif
                        @if(session('coupon_code'))
                            <p class="text-xs text-green-600">Kod "{{ session('coupon_code') }}" został zastosowany</p>
                        @endif
                    </form>

                    <!-- Totals -->
                    <div class="space-y-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Suma częściowa</span>
                            <span class="text-gray-900 dark:text-white font-medium">{{ number_format($subtotal, 2, ',', ' ') }} zł</span>
                        </div>
                        @if(isset($discount) && $discount > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-green-600">Rabat</span>
                                <span class="text-green-600 font-medium">-{{ number_format($discount, 2, ',', ' ') }} zł</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Dostawa</span>
                            <span class="text-gray-900 dark:text-white font-medium">
                                @if($subtotal >= 299)
                                    <span class="text-green-600">Darmowa</span>
                                @else
                                    od 12,99 zł
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-gray-200 dark:border-gray-700">
                            <span class="text-base font-semibold text-gray-900 dark:text-white">Razem</span>
                            <span class="text-xl font-bold text-primary-600">{{ number_format($total, 2, ',', ' ') }} zł</span>
                        </div>
                    </div>

                    <!-- Checkout Button -->
                    <a href="{{ route('checkout.index') }}" class="btn-primary w-full py-3 text-center rounded-xl font-semibold block">
                        Przejdź do kasy
                    </a>

                    <!-- Continue Shopping -->
                    <a href="{{ route('shop.index') }}" class="block text-center text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400 transition">
                        ← Kontynuuj zakupy
                    </a>
                </div>
            </div>
        </div>
    @else
        <!-- Empty Cart -->
        <div class="text-center py-16">
            <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Twój koszyk jest pusty</h2>
            <p class="text-gray-500 dark:text-gray-400 mb-6">Dodaj produkty do koszyka, aby kontynuować zakupy.</p>
            <a href="{{ route('shop.index') }}" class="btn-primary px-8 py-3 rounded-xl inline-block">
                Przejdź do sklepu
            </a>
        </div>
    @endif
</div>
@endsection
