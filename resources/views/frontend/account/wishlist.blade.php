@extends('layouts.app')

@section('title', 'Lista życzeń - Vibezz Perfumes')

@section('content')
<div class="page-container py-8">
    <!-- Breadcrumbs -->
    <nav class="mb-6 text-sm text-gray-500 dark:text-gray-400">
        <a href="{{ route('home') }}" class="hover:text-primary-600">Strona główna</a>
        <span class="mx-2">/</span>
        <a href="{{ route('account.index') }}" class="hover:text-primary-600">Moje konto</a>
        <span class="mx-2">/</span>
        <span class="text-gray-700 dark:text-gray-300">Lista życzeń</span>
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
                    <h1 class="text-xl font-display font-bold text-gray-900 dark:text-white">Lista życzeń</h1>
                    @if(isset($wishlistItems) && $wishlistItems->count() > 0)
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $wishlistItems->count() }} {{ trans_choice('produkt|produkty|produktów', $wishlistItems->count()) }}</p>
                    @endif
                </div>

                @if(isset($wishlistItems) && $wishlistItems->count() > 0)
                    <div class="p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                            @foreach($wishlistItems as $item)
                                <div class="group relative bg-gray-50 dark:bg-gray-700/50 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-600 hover:shadow-md transition">
                                    <!-- Remove Button -->
                                    <form action="{{ route('wishlist.remove', $item->product) }}" method="POST" class="absolute top-3 right-3 z-10">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-white dark:bg-gray-800 rounded-full shadow-sm hover:bg-red-50 dark:hover:bg-red-900/30 hover:text-red-500 text-gray-400 transition" title="Usuń z listy życzeń">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </form>

                                    <!-- Product Image -->
                                    <a href="{{ route('shop.product', $item->product->slug) }}" class="block aspect-square overflow-hidden">
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    </a>

                                    <!-- Product Info -->
                                    <div class="p-4">
                                        <a href="{{ route('shop.product', $item->product->slug) }}" class="block">
                                            <h3 class="font-medium text-gray-900 dark:text-white text-sm group-hover:text-primary-600 transition line-clamp-2 mb-2">{{ $item->product->name }}</h3>
                                        </a>

                                        <div class="flex items-center justify-between">
                                            <div>
                                                @if($item->product->sale_price)
                                                    <span class="text-sm font-bold text-red-600">{{ number_format($item->product->sale_price, 2, ',', ' ') }} zł</span>
                                                    <span class="text-xs text-gray-400 line-through ml-1">{{ number_format($item->product->price, 2, ',', ' ') }} zł</span>
                                                @else
                                                    <span class="text-sm font-bold text-gray-900 dark:text-white">{{ number_format($item->product->price, 2, ',', ' ') }} zł</span>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Add to Cart -->
                                        <form action="{{ route('cart.add', $item->product) }}" method="POST" class="mt-3">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="w-full btn-primary py-2 text-xs font-semibold rounded-lg flex items-center justify-center gap-1.5">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                                Dodaj do koszyka
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Twoja lista życzeń jest pusta</h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-4">Dodaj produkty do listy życzeń, aby śledzić swoje ulubione zapachy.</p>
                        <a href="{{ route('shop.index') }}" class="btn-primary px-6 py-2.5 rounded-lg inline-block">Przejdź do sklepu</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
