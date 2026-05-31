@extends('layouts.app')

@section('title', 'Zamówienie - Vibezz Perfumes')

@section('content')
<div class="page-container py-8">
    <!-- Breadcrumbs -->
    <nav class="mb-6 text-sm text-gray-500 dark:text-gray-400">
        <a href="{{ route('home') }}" class="hover:text-primary-600">Strona główna</a>
        <span class="mx-2">/</span>
        <a href="{{ route('cart.index') }}" class="hover:text-primary-600">Koszyk</a>
        <span class="mx-2">/</span>
        <span class="text-gray-700 dark:text-gray-300">Zamówienie</span>
    </nav>

    <h1 class="text-2xl md:text-3xl font-display font-bold text-gray-900 dark:text-white mb-8">Składanie zamówienia</h1>

    <form action="{{ route('checkout.store') }}" method="POST" x-data="checkoutForm()">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Forms -->
            <div class="lg:col-span-2 space-y-8">

                <!-- Step 1: Billing Info -->
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-8 h-8 bg-primary-600 text-white rounded-full flex items-center justify-center text-sm font-bold">1</span>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Dane do wysyłki</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Imię i nazwisko *</label>
                            <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name ?? '') }}" class="input-field" required>
                            @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Adres e-mail *</label>
                            <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="input-field" required>
                            @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Numer telefonu *</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="+48" class="input-field" required>
                            @error('phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Adres (ulica i numer) *</label>
                            <input type="text" name="address" id="address" value="{{ old('address', auth()->user()->address ?? '') }}" class="input-field" required>
                            @error('address') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Miasto *</label>
                            <input type="text" name="city" id="city" value="{{ old('city', auth()->user()->city ?? '') }}" class="input-field" required>
                            @error('city') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="postal_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kod pocztowy *</label>
                            <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', auth()->user()->postal_code ?? '') }}" placeholder="00-000" class="input-field" required>
                            @error('postal_code') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>


                <!-- Step 2: Shipping Method -->
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-8 h-8 bg-primary-600 text-white rounded-full flex items-center justify-center text-sm font-bold">2</span>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Metoda dostawy</h2>
                    </div>
                    <div class="space-y-3">
                        <label class="flex items-center justify-between p-4 border border-gray-200 dark:border-gray-700 rounded-lg cursor-pointer hover:border-primary-300 dark:hover:border-primary-600 transition" :class="shipping === 'inpost_paczkomat' ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : ''">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="shipping_method" value="inpost_paczkomat" x-model="shipping" class="text-primary-600 focus:ring-primary-500" {{ old('shipping_method') === 'inpost_paczkomat' ? 'checked' : '' }}>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white text-sm">InPost Paczkomat</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Dostawa w 1-2 dni robocze</p>
                                </div>
                            </div>
                            <span class="font-semibold text-gray-900 dark:text-white text-sm">12,99 zł</span>
                        </label>

                        <label class="flex items-center justify-between p-4 border border-gray-200 dark:border-gray-700 rounded-lg cursor-pointer hover:border-primary-300 dark:hover:border-primary-600 transition" :class="shipping === 'inpost_kurier' ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : ''">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="shipping_method" value="inpost_kurier" x-model="shipping" class="text-primary-600 focus:ring-primary-500" {{ old('shipping_method') === 'inpost_kurier' ? 'checked' : '' }}>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white text-sm">InPost Kurier</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Dostawa w 1-2 dni robocze pod drzwi</p>
                                </div>
                            </div>
                            <span class="font-semibold text-gray-900 dark:text-white text-sm">16,99 zł</span>
                        </label>

                        <label class="flex items-center justify-between p-4 border border-gray-200 dark:border-gray-700 rounded-lg cursor-pointer hover:border-primary-300 dark:hover:border-primary-600 transition" :class="shipping === 'dpd_kurier' ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : ''">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="shipping_method" value="dpd_kurier" x-model="shipping" class="text-primary-600 focus:ring-primary-500" {{ old('shipping_method') === 'dpd_kurier' ? 'checked' : '' }}>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white text-sm">DPD Kurier</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Dostawa w 2-3 dni robocze</p>
                                </div>
                            </div>
                            <span class="font-semibold text-gray-900 dark:text-white text-sm">14,99 zł</span>
                        </label>
                    </div>
                    @error('shipping_method') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
                </div>


                <!-- Step 3: Payment Method -->
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-8 h-8 bg-primary-600 text-white rounded-full flex items-center justify-center text-sm font-bold">3</span>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Metoda płatności</h2>
                    </div>
                    <div class="space-y-3">
                        <label class="flex items-center p-4 border border-gray-200 dark:border-gray-700 rounded-lg cursor-pointer hover:border-primary-300 dark:hover:border-primary-600 transition" :class="payment === 'przelewy24' ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : ''">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="przelewy24" x-model="payment" class="text-primary-600 focus:ring-primary-500" {{ old('payment_method', 'przelewy24') === 'przelewy24' ? 'checked' : '' }}>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white text-sm">Przelewy24</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Szybki przelew online, karty płatnicze</p>
                                </div>
                            </div>
                        </label>

                        <label class="flex items-center p-4 border border-gray-200 dark:border-gray-700 rounded-lg cursor-pointer hover:border-primary-300 dark:hover:border-primary-600 transition" :class="payment === 'blik' ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : ''">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="blik" x-model="payment" class="text-primary-600 focus:ring-primary-500" {{ old('payment_method') === 'blik' ? 'checked' : '' }}>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white text-sm">BLIK</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Płatność kodem BLIK</p>
                                </div>
                            </div>
                        </label>

                        <label class="flex items-center p-4 border border-gray-200 dark:border-gray-700 rounded-lg cursor-pointer hover:border-primary-300 dark:hover:border-primary-600 transition" :class="payment === 'przelew_tradycyjny' ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : ''">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="przelew_tradycyjny" x-model="payment" class="text-primary-600 focus:ring-primary-500" {{ old('payment_method') === 'przelew_tradycyjny' ? 'checked' : '' }}>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white text-sm">Przelew tradycyjny</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Przelew bankowy na konto sklepu</p>
                                </div>
                            </div>
                        </label>

                        <label class="flex items-center p-4 border border-gray-200 dark:border-gray-700 rounded-lg cursor-pointer hover:border-primary-300 dark:hover:border-primary-600 transition" :class="payment === 'za_pobraniem' ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : ''">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="za_pobraniem" x-model="payment" class="text-primary-600 focus:ring-primary-500" {{ old('payment_method') === 'za_pobraniem' ? 'checked' : '' }}>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white text-sm">Za pobraniem</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Płatność przy odbiorze (+5,00 zł)</p>
                                </div>
                            </div>
                        </label>
                    </div>
                    @error('payment_method') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
                </div>

                <!-- Terms & Submit -->
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                    <div class="space-y-4">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" name="terms" class="mt-1 text-primary-600 focus:ring-primary-500 rounded" required {{ old('terms') ? 'checked' : '' }}>
                            <span class="text-sm text-gray-600 dark:text-gray-400">
                                Akceptuję <a href="{{ route('pages.terms') }}" class="text-primary-600 hover:underline" target="_blank">regulamin sklepu</a> oraz
                                <a href="{{ route('pages.privacy') }}" class="text-primary-600 hover:underline" target="_blank">politykę prywatności</a>. *
                            </span>
                        </label>
                        @error('terms') <p class="text-xs text-red-500">{{ $message }}</p> @enderror

                        <button type="submit" class="btn-primary w-full py-4 text-base font-semibold rounded-xl flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Zamawiam i płacę
                        </button>
                    </div>
                </div>
            </div>


            <!-- Right Column - Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700 sticky top-24">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Twoje zamówienie</h2>

                    <!-- Items -->
                    <div class="space-y-3 mb-4 max-h-64 overflow-y-auto">
                        @foreach($cartItems as $id => $item)
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-12 h-12 object-cover rounded-lg flex-shrink-0">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $item['name'] }}</p>
                                    <p class="text-xs text-gray-500">x{{ $item['quantity'] }}</p>
                                </div>
                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} zł</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Totals -->
                    <div class="space-y-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Produkty</span>
                            <span class="text-gray-900 dark:text-white">{{ number_format($subtotal, 2, ',', ' ') }} zł</span>
                        </div>
                        @if(isset($discount) && $discount > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-green-600">Rabat</span>
                                <span class="text-green-600">-{{ number_format($discount, 2, ',', ' ') }} zł</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Dostawa</span>
                            <span class="text-gray-900 dark:text-white" x-text="shippingLabel()">od 12,99 zł</span>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-gray-200 dark:border-gray-700">
                            <span class="font-semibold text-gray-900 dark:text-white">Razem</span>
                            <span class="text-xl font-bold text-primary-600" x-text="totalLabel()">{{ number_format($total, 2, ',', ' ') }} zł</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function checkoutForm() {
        return {
            shipping: '{{ old("shipping_method", "inpost_paczkomat") }}',
            payment: '{{ old("payment_method", "przelewy24") }}',
            shippingCosts: {
                inpost_paczkomat: 12.99,
                inpost_kurier: 16.99,
                dpd_kurier: 14.99
            },
            get shippingCost() {
                return this.shippingCosts[this.shipping] || 12.99;
            },
            get codFee() {
                return this.payment === 'za_pobraniem' ? 5.00 : 0;
            },
            shippingLabel() {
                return this.shippingCost.toFixed(2).replace('.', ',') + ' zł';
            },
            totalLabel() {
                let subtotal = {{ $subtotal - ($discount ?? 0) }};
                let total = subtotal + this.shippingCost + this.codFee;
                return total.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' zł';
            }
        }
    }
</script>
@endsection
