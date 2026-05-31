@props(['product'])

<div class="product-card">
    <a href="{{ route('shop.product', $product->slug) }}" class="block relative overflow-hidden">
        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/400x400/9333ea/ffffff?text=' . urlencode($product->name) }}"
             alt="{{ $product->name }}"
             class="product-card-image">
        @if($product->isOnSale())
            <span class="absolute top-3 left-3 badge badge-red">-{{ $product->getDiscountPercentage() }}%</span>
        @endif
        @if($product->is_new)
            <span class="absolute top-3 right-3 badge badge-primary">Nowość</span>
        @endif
    </a>
    <div class="p-4">
        <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">
            {{ $product->category->name ?? '' }}
        </div>
        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">
            <a href="{{ route('shop.product', $product->slug) }}" class="hover:text-primary-600 transition">
                {{ $product->name }}
            </a>
        </h3>
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                @if($product->isOnSale())
                    <span class="text-lg font-bold text-red-600">{{ number_format($product->sale_price, 2) }} zł</span>
                    <span class="text-sm text-gray-400 line-through">{{ number_format($product->price, 2) }} zł</span>
                @else
                    <span class="text-lg font-bold text-gray-900 dark:text-white">{{ number_format($product->price, 2) }} zł</span>
                @endif
            </div>
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="p-2 text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg transition" title="Dodaj do koszyka">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </button>
            </form>
        </div>
    </div>
</div>
