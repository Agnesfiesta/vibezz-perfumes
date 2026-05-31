@extends('layouts.app')

@section('title', $product->name . ' - Vibezz Perfumes')
@section('meta_description', Str::limit($product->description, 160))

@section('content')
<div class="page-container py-8">
    <!-- Breadcrumbs -->
    <nav class="mb-6 text-sm text-gray-500 dark:text-gray-400">
        <a href="{{ route('home') }}" class="hover:text-primary-600">Strona główna</a>
        <span class="mx-2">/</span>
        <a href="{{ route('shop.index') }}" class="hover:text-primary-600">Sklep</a>
        @if($product->category)
            <span class="mx-2">/</span>
            <a href="{{ route('shop.category', $product->category->slug) }}" class="hover:text-primary-600">{{ $product->category->name }}</a>
        @endif
        <span class="mx-2">/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ $product->name }}</span>
    </nav>

    <!-- Product Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12" x-data="productGallery()">
        <!-- Image Gallery -->
        <div class="space-y-4">
            <div class="relative aspect-square bg-white dark:bg-gray-800 rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700">
                <img :src="currentImage" :alt="'{{ $product->name }}'" class="w-full h-full object-cover transition-all duration-300">
                @if($product->sale_price)
                    <span class="absolute top-4 left-4 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full">PROMOCJA</span>
                @endif
            </div>
            <div class="grid grid-cols-4 gap-3">
                @php
                    $images = $product->images ?? [$product->image];
                @endphp
                @foreach($images as $index => $image)
                    <button @click="setImage('{{ asset('storage/' . $image) }}', {{ $index }})"
                        :class="activeIndex === {{ $index }} ? 'ring-2 ring-primary-500' : 'ring-1 ring-gray-200 dark:ring-gray-700'"
                        class="aspect-square rounded-lg overflow-hidden bg-white dark:bg-gray-800 transition">
                        <img src="{{ asset('storage/' . $image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    </button>
                @endforeach
            </div>
        </div>


        <!-- Product Info -->
        <div class="space-y-6">
            <div>
                <h1 class="text-2xl md:text-3xl font-display font-bold text-gray-900 dark:text-white">{{ $product->name }}</h1>
                @if($product->brand)
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $product->brand }}</p>
                @endif
            </div>

            <!-- Rating -->
            @if($product->reviews_count > 0)
                <div class="flex items-center gap-2">
                    <div class="flex items-center">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-5 h-5 {{ $i <= round($product->reviews_avg_rating) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                    <span class="text-sm text-gray-600 dark:text-gray-400">({{ $product->reviews_count }} {{ trans_choice('opinia|opinii|opinii', $product->reviews_count) }})</span>
                </div>
            @endif

            <!-- Price -->
            <div class="flex items-baseline gap-3">
                @if($product->sale_price)
                    <span class="text-3xl font-bold text-red-600">{{ number_format($product->sale_price, 2, ',', ' ') }} zł</span>
                    <span class="text-xl text-gray-400 line-through">{{ number_format($product->price, 2, ',', ' ') }} zł</span>
                    @php $discount = round((1 - $product->sale_price / $product->price) * 100); @endphp
                    <span class="text-sm font-semibold text-red-500 bg-red-50 px-2 py-1 rounded">-{{ $discount }}%</span>
                @else
                    <span class="text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($product->price, 2, ',', ' ') }} zł</span>
                @endif
            </div>

            <!-- Volume -->
            @if($product->volume)
                <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Pojemność: <strong>{{ $product->volume }} ml</strong></span>
                </div>
            @endif

            <!-- Description -->
            <div class="prose prose-sm dark:prose-invert max-w-none">
                <p class="text-gray-600 dark:text-gray-300">{{ $product->description }}</p>
            </div>


            <!-- Fragrance Notes Tabs -->
            @if($product->top_notes || $product->heart_notes || $product->base_notes)
                <div x-data="{ activeTab: 'top' }" class="border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                    <div class="flex border-b border-gray-200 dark:border-gray-700">
                        <button @click="activeTab = 'top'" :class="activeTab === 'top' ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 border-b-2 border-primary-600' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800'" class="flex-1 px-4 py-3 text-sm font-medium transition">
                            Nuty górne
                        </button>
                        <button @click="activeTab = 'heart'" :class="activeTab === 'heart' ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 border-b-2 border-primary-600' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800'" class="flex-1 px-4 py-3 text-sm font-medium transition">
                            Nuty serca
                        </button>
                        <button @click="activeTab = 'base'" :class="activeTab === 'base' ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 border-b-2 border-primary-600' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800'" class="flex-1 px-4 py-3 text-sm font-medium transition">
                            Nuty bazy
                        </button>
                    </div>
                    <div class="p-4">
                        <div x-show="activeTab === 'top'" x-transition>
                            <div class="flex flex-wrap gap-2">
                                @foreach(explode(',', $product->top_notes ?? '') as $note)
                                    @if(trim($note))
                                        <span class="px-3 py-1 bg-yellow-50 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-400 text-sm rounded-full border border-yellow-200 dark:border-yellow-800">{{ trim($note) }}</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div x-show="activeTab === 'heart'" x-transition>
                            <div class="flex flex-wrap gap-2">
                                @foreach(explode(',', $product->heart_notes ?? '') as $note)
                                    @if(trim($note))
                                        <span class="px-3 py-1 bg-pink-50 dark:bg-pink-900/20 text-pink-700 dark:text-pink-400 text-sm rounded-full border border-pink-200 dark:border-pink-800">{{ trim($note) }}</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div x-show="activeTab === 'base'" x-transition>
                            <div class="flex flex-wrap gap-2">
                                @foreach(explode(',', $product->base_notes ?? '') as $note)
                                    @if(trim($note))
                                        <span class="px-3 py-1 bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 text-sm rounded-full border border-amber-200 dark:border-amber-800">{{ trim($note) }}</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif


            <!-- Add to Cart Form -->
            <form action="{{ route('cart.add', $product) }}" method="POST" class="space-y-4">
                @csrf
                <div class="flex items-center gap-4">
                    <label for="quantity" class="text-sm font-medium text-gray-700 dark:text-gray-300">Ilość:</label>
                    <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-lg" x-data="{ qty: 1 }">
                        <button type="button" @click="qty = Math.max(1, qty - 1)" class="px-3 py-2 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-l-lg transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                        </button>
                        <input type="number" name="quantity" x-model="qty" min="1" max="99" class="w-14 text-center border-0 bg-transparent text-gray-900 dark:text-white focus:ring-0" id="quantity">
                        <button type="button" @click="qty = Math.min(99, qty + 1)" class="px-3 py-2 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-r-lg transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 btn-primary py-3 text-base font-semibold rounded-xl flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        Dodaj do koszyka
                    </button>
                    @auth
                        <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="p-3 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/20 hover:border-red-300 dark:hover:border-red-700 transition group" title="Dodaj do listy życzeń">
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-red-500 transition {{ $product->isWishlisted ? 'text-red-500 fill-current' : '' }}" fill="{{ $product->isWishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </button>
                        </form>
                    @endauth
                </div>
            </form>

            <!-- Trust badges -->
            <div class="grid grid-cols-3 gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                <div class="text-center">
                    <svg class="w-6 h-6 mx-auto text-primary-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Darmowa dostawa od 299 zł</p>
                </div>
                <div class="text-center">
                    <svg class="w-6 h-6 mx-auto text-primary-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <p class="text-xs text-gray-600 dark:text-gray-400">100% oryginalne</p>
                </div>
                <div class="text-center">
                    <svg class="w-6 h-6 mx-auto text-primary-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <p class="text-xs text-gray-600 dark:text-gray-400">14 dni na zwrot</p>
                </div>
            </div>
        </div>
    </div>


    <!-- Reviews Section -->
    <section class="mt-16" id="reviews">
        <h2 class="text-2xl font-display font-bold text-gray-900 dark:text-white mb-8">Opinie klientów</h2>

        @if($product->reviews->count() > 0)
            <div class="grid gap-6 mb-8">
                @foreach($product->reviews as $review)
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-semibold text-primary-700 dark:text-primary-400">{{ strtoupper(substr($review->user->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $review->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $review->created_at->format('d.m.Y') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 text-sm">{{ $review->comment }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-400 mb-8">Ten produkt nie ma jeszcze opinii. Bądź pierwszy!</p>
        @endif

        <!-- Add Review Form -->
        @auth
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Dodaj opinię</h3>
                <form action="{{ route('reviews.store', $product) }}" method="POST" class="space-y-4">
                    @csrf
                    <div x-data="{ rating: 0, hovered: 0 }">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Ocena</label>
                        <div class="flex items-center gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" @click="rating = {{ $i }}" @mouseenter="hovered = {{ $i }}" @mouseleave="hovered = 0">
                                    <svg class="w-8 h-8 cursor-pointer transition" :class="(hovered >= {{ $i }} || rating >= {{ $i }}) ? 'text-yellow-400' : 'text-gray-300'" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="rating" x-model="rating">
                    </div>
                    <div>
                        <label for="comment" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Twoja opinia</label>
                        <textarea name="comment" id="comment" rows="4" class="input-field" placeholder="Opisz swoje wrażenia z użytkowania tego zapachu..." required></textarea>
                    </div>
                    <button type="submit" class="btn-primary px-6 py-2 rounded-lg">Wyślij opinię</button>
                </form>
            </div>
        @else
            <p class="text-sm text-gray-500 dark:text-gray-400">
                <a href="{{ route('login') }}" class="text-primary-600 hover:underline">Zaloguj się</a>, aby dodać opinię.
            </p>
        @endauth
    </section>


    <!-- Related Products -->
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <section class="mt-16">
            <h2 class="text-2xl font-display font-bold text-gray-900 dark:text-white mb-8">Podobne produkty</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <a href="{{ route('shop.product', $related->slug) }}" class="group bg-white dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 hover:shadow-lg transition">
                        <div class="aspect-square overflow-hidden">
                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                        <div class="p-4">
                            <h3 class="font-medium text-gray-900 dark:text-white text-sm group-hover:text-primary-600 transition line-clamp-2">{{ $related->name }}</h3>
                            <div class="mt-2">
                                @if($related->sale_price)
                                    <span class="text-sm font-bold text-red-600">{{ number_format($related->sale_price, 2, ',', ' ') }} zł</span>
                                    <span class="text-xs text-gray-400 line-through ml-1">{{ number_format($related->price, 2, ',', ' ') }} zł</span>
                                @else
                                    <span class="text-sm font-bold text-gray-900 dark:text-white">{{ number_format($related->price, 2, ',', ' ') }} zł</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>

<script>
    function productGallery() {
        return {
            currentImage: '{{ asset("storage/" . ($product->images[0] ?? $product->image)) }}',
            activeIndex: 0,
            setImage(src, index) {
                this.currentImage = src;
                this.activeIndex = index;
            }
        }
    }
</script>
@endsection
