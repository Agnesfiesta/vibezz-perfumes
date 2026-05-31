@extends('layouts.app')

@section('title', isset($category) ? $category->name : 'Sklep - Vibezz Perfumes')

@section('content')
<div class="page-container py-8">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <aside class="w-full lg:w-64 flex-shrink-0">
            <div class="card p-6 sticky top-24">
                <h3 class="font-semibold text-lg mb-4">Filtry</h3>
                <form action="{{ route('shop.index') }}" method="GET">
                    <!-- Categories -->
                    <div class="mb-6">
                        <h4 class="font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">Kategorie</h4>
                        <ul class="space-y-2">
                            @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('shop.category', $cat->slug) }}" class="text-sm {{ (isset($category) && $category->id === $cat->id) ? 'text-primary-600 font-semibold' : 'text-gray-600 hover:text-primary-600' }} transition">
                                    {{ $cat->name }} ({{ $cat->active_products_count }})
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    <!-- Price -->
                    <div class="mb-6">
                        <h4 class="font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">Cena</h4>
                        <div class="flex gap-2">
                            <input type="number" name="cena_min" placeholder="Od" value="{{ request('cena_min') }}" class="input-field text-sm py-2">
                            <input type="number" name="cena_max" placeholder="Do" value="{{ request('cena_max') }}" class="input-field text-sm py-2">
                        </div>
                    </div>
                    <!-- Gender -->
                    <div class="mb-6">
                        <h4 class="font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">Płeć</h4>
                        <select name="plec" class="input-field text-sm py-2">
                            <option value="">Wszystkie</option>
                            <option value="damskie" {{ request('plec') === 'damskie' ? 'selected' : '' }}>Damskie</option>
                            <option value="meskie" {{ request('plec') === 'meskie' ? 'selected' : '' }}>Męskie</option>
                            <option value="unisex" {{ request('plec') === 'unisex' ? 'selected' : '' }}>Unisex</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary w-full btn-sm">Filtruj</button>
                </form>
            </div>
        </aside>

        <!-- Products Grid -->
        <div class="flex-1">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                <div>
                    <h1 class="text-2xl font-display font-bold text-gray-900 dark:text-white">
                        {{ isset($category) ? $category->name : (isset($query) ? "Wyniki dla: \"$query\"" : 'Wszystkie perfumy') }}
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">{{ $products->total() }} produktów</p>
                </div>
                <form action="{{ url()->current() }}" method="GET">
                    <select name="sortuj" onchange="this.form.submit()" class="input-field text-sm py-2 w-48">
                        <option value="najnowsze" {{ request('sortuj') === 'najnowsze' ? 'selected' : '' }}>Najnowsze</option>
                        <option value="cena_rosnaco" {{ request('sortuj') === 'cena_rosnaco' ? 'selected' : '' }}>Cena: rosnąco</option>
                        <option value="cena_malejaco" {{ request('sortuj') === 'cena_malejaco' ? 'selected' : '' }}>Cena: malejąco</option>
                        <option value="nazwa_az" {{ request('sortuj') === 'nazwa_az' ? 'selected' : '' }}>Nazwa: A-Z</option>
                        <option value="popularne" {{ request('sortuj') === 'popularne' ? 'selected' : '' }}>Najpopularniejsze</option>
                    </select>
                </form>
            </div>

            <!-- Grid -->
            @if($products->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($products as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
            @else
            <div class="text-center py-16">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <p class="text-gray-500 text-lg">Nie znaleziono produktów.</p>
                <a href="{{ route('shop.index') }}" class="btn-primary mt-4">Pokaż wszystkie</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
