@extends('layouts.app')

@section('title', 'Vibezz Perfumes - Ekskluzywne perfumy online')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-primary-900 via-primary-800 to-primary-900 text-white py-20 md:py-32">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="page-container relative z-10">
        <div class="max-w-2xl">
            <h1 class="text-4xl md:text-6xl font-display font-bold mb-6 animate-fade-in">Odkryj swój <span class="text-gold-400">zapach</span></h1>
            <p class="text-lg md:text-xl text-gray-200 mb-8">Ekskluzywne kompozycje zapachowe stworzone z pasją. Każdy flakon to opowieść zapisana w nutach.</p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('shop.index') }}" class="btn-gold btn-lg">Odkryj kolekcję</a>
                <a href="{{ route('pages.about') }}" class="btn-secondary btn-lg border-white text-white hover:bg-white/10">Poznaj nas</a>
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-16">
    <div class="page-container">
        <div class="text-center mb-12">
            <h2 class="section-title">Kategorie</h2>
            <p class="section-subtitle">Znajdź idealny zapach dla siebie</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($categories as $category)
            <a href="{{ route('shop.category', $category->slug) }}" class="group relative overflow-hidden rounded-2xl h-64 flex items-end">
                <div class="absolute inset-0 bg-gradient-to-t from-primary-900/80 to-transparent z-10"></div>
                <div class="absolute inset-0 bg-primary-{{ $loop->index * 200 + 200 }} group-hover:scale-105 transition-transform duration-500"></div>
                <div class="relative z-20 p-6 text-white">
                    <h3 class="text-2xl font-display font-bold mb-1">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-200">{{ $category->activeProducts->count() }} produktów</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Bestsellers -->
<section class="py-16 bg-white dark:bg-gray-800">
    <div class="page-container">
        <div class="text-center mb-12">
            <h2 class="section-title">Bestsellery</h2>
            <p class="section-subtitle">Najchętniej wybierane perfumy</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('shop.index') }}" class="btn-primary">Zobacz wszystkie produkty</a>
        </div>
    </div>
</section>

<!-- Promo Banner -->
<section class="py-16 bg-gradient-to-r from-gold-500 to-gold-600 text-white">
    <div class="page-container text-center">
        <h2 class="text-3xl md:text-4xl font-display font-bold mb-4">Darmowa dostawa od 299 zł</h2>
        <p class="text-lg opacity-90 mb-6">Zamów teraz i otrzymaj eleganckie opakowanie prezentowe gratis!</p>
        <a href="{{ route('shop.index') }}" class="inline-flex items-center px-8 py-4 bg-white text-gold-700 font-bold rounded-lg shadow-lg hover:bg-gray-100 transition">Zamów teraz</a>
    </div>
</section>

<!-- New Products -->
@if($newProducts->count())
<section class="py-16">
    <div class="page-container">
        <div class="text-center mb-12">
            <h2 class="section-title">Nowości</h2>
            <p class="section-subtitle">Świeżo dodane do kolekcji</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($newProducts as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Sale Products -->
@if($saleProducts->count())
<section class="py-16 bg-red-50 dark:bg-gray-800">
    <div class="page-container">
        <div class="text-center mb-12">
            <h2 class="section-title text-red-700 dark:text-red-400">Promocje</h2>
            <p class="section-subtitle">Nie przegap okazji!</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($saleProducts as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Reviews -->
@if($reviews->count())
<section class="py-16">
    <div class="page-container">
        <div class="text-center mb-12">
            <h2 class="section-title">Opinie klientów</h2>
            <p class="section-subtitle">Co mówią o nas nasi klienci</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($reviews as $review)
            <div class="card p-6">
                <div class="flex items-center gap-1 mb-3">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-gold-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="text-gray-600 dark:text-gray-300 text-sm mb-3">{{ Str::limit($review->content, 120) }}</p>
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span class="font-medium">{{ $review->user->name }}</span>
                    <span>{{ $review->product->name }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Newsletter -->
<section class="py-16 bg-primary-900 text-white">
    <div class="page-container text-center">
        <h2 class="text-3xl font-display font-bold mb-4">Zapisz się do newslettera</h2>
        <p class="text-gray-300 mb-8 max-w-md mx-auto">Otrzymaj 10% rabatu na pierwsze zakupy i bądź na bieżąco z nowościami.</p>
        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="max-w-md mx-auto flex gap-3">
            @csrf
            <input type="email" name="email" placeholder="Twój adres e-mail" required class="flex-1 px-4 py-3 rounded-lg text-gray-900 focus:ring-2 focus:ring-gold-400">
            <button type="submit" class="btn-gold">Zapisz się</button>
        </form>
    </div>
</section>

<!-- Blog -->
@if($blogPosts->count())
<section class="py-16">
    <div class="page-container">
        <div class="text-center mb-12">
            <h2 class="section-title">Blog</h2>
            <p class="section-subtitle">Porady i inspiracje ze świata perfum</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($blogPosts as $post)
            <article class="card">
                <div class="h-48 bg-primary-100 dark:bg-primary-900/30"></div>
                <div class="p-6">
                    <span class="badge badge-primary mb-2">{{ $post->category_label }}</span>
                    <h3 class="font-semibold text-lg mb-2"><a href="{{ route('blog.show', $post->slug) }}" class="hover:text-primary-600 transition">{{ $post->title }}</a></h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $post->excerpt }}</p>
                    <div class="mt-4 text-xs text-gray-500">{{ $post->published_at->format('d.m.Y') }}</div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
