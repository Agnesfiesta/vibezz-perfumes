@extends('layouts.admin')

@section('title', 'Ustawienia')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Ustawienia sklepu</h2>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    @method('PUT')

    <div class="space-y-6">
        <!-- Dane ogólne -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informacje ogólne</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="shop_name" class="block text-sm font-medium text-gray-700 mb-1">Nazwa sklepu</label>
                    <input type="text" name="shop_name" id="shop_name" value="{{ old('shop_name', $settings['shop_name'] ?? '') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="shop_email" class="block text-sm font-medium text-gray-700 mb-1">E-mail kontaktowy</label>
                    <input type="email" name="shop_email" id="shop_email" value="{{ old('shop_email', $settings['shop_email'] ?? '') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="shop_phone" class="block text-sm font-medium text-gray-700 mb-1">Telefon</label>
                    <input type="text" name="shop_phone" id="shop_phone" value="{{ old('shop_phone', $settings['shop_phone'] ?? '') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="shop_address" class="block text-sm font-medium text-gray-700 mb-1">Adres</label>
                    <input type="text" name="shop_address" id="shop_address" value="{{ old('shop_address', $settings['shop_address'] ?? '') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="sm:col-span-2">
                    <label for="shop_description" class="block text-sm font-medium text-gray-700 mb-1">Opis sklepu</label>
                    <textarea name="shop_description" id="shop_description" rows="3"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('shop_description', $settings['shop_description'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Dostawa -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Koszty dostawy</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="shipping_cost_standard" class="block text-sm font-medium text-gray-700 mb-1">Dostawa standardowa (zł)</label>
                    <input type="number" name="shipping_cost_standard" id="shipping_cost_standard" step="0.01" min="0"
                        value="{{ old('shipping_cost_standard', $settings['shipping_cost_standard'] ?? '14.99') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="shipping_cost_express" class="block text-sm font-medium text-gray-700 mb-1">Dostawa ekspresowa (zł)</label>
                    <input type="number" name="shipping_cost_express" id="shipping_cost_express" step="0.01" min="0"
                        value="{{ old('shipping_cost_express', $settings['shipping_cost_express'] ?? '24.99') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="free_shipping_threshold" class="block text-sm font-medium text-gray-700 mb-1">Darmowa dostawa od (zł)</label>
                    <input type="number" name="free_shipping_threshold" id="free_shipping_threshold" step="0.01" min="0"
                        value="{{ old('free_shipping_threshold', $settings['free_shipping_threshold'] ?? '199') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="shipping_cost_inpost" class="block text-sm font-medium text-gray-700 mb-1">InPost Paczkomaty (zł)</label>
                    <input type="number" name="shipping_cost_inpost" id="shipping_cost_inpost" step="0.01" min="0"
                        value="{{ old('shipping_cost_inpost', $settings['shipping_cost_inpost'] ?? '12.99') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
        </div>

        <!-- SEO -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">SEO</h3>

            <div class="space-y-4">
                <div>
                    <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-1">Meta tytuł strony głównej</label>
                    <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $settings['meta_title'] ?? '') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-1">Meta opis strony głównej</label>
                    <textarea name="meta_description" id="meta_description" rows="2"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('meta_description', $settings['meta_description'] ?? '') }}</textarea>
                </div>
                <div>
                    <label for="meta_keywords" class="block text-sm font-medium text-gray-700 mb-1">Słowa kluczowe (oddzielone przecinkami)</label>
                    <input type="text" name="meta_keywords" id="meta_keywords" value="{{ old('meta_keywords', $settings['meta_keywords'] ?? '') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
        </div>

        <!-- Media społecznościowe -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Media społecznościowe</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="social_facebook" class="block text-sm font-medium text-gray-700 mb-1">Facebook URL</label>
                    <input type="url" name="social_facebook" id="social_facebook" value="{{ old('social_facebook', $settings['social_facebook'] ?? '') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="https://facebook.com/...">
                </div>
                <div>
                    <label for="social_instagram" class="block text-sm font-medium text-gray-700 mb-1">Instagram URL</label>
                    <input type="url" name="social_instagram" id="social_instagram" value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="https://instagram.com/...">
                </div>
                <div>
                    <label for="social_tiktok" class="block text-sm font-medium text-gray-700 mb-1">TikTok URL</label>
                    <input type="url" name="social_tiktok" id="social_tiktok" value="{{ old('social_tiktok', $settings['social_tiktok'] ?? '') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="https://tiktok.com/...">
                </div>
                <div>
                    <label for="social_youtube" class="block text-sm font-medium text-gray-700 mb-1">YouTube URL</label>
                    <input type="url" name="social_youtube" id="social_youtube" value="{{ old('social_youtube', $settings['social_youtube'] ?? '') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="https://youtube.com/...">
                </div>
            </div>
        </div>

        <!-- Przycisk zapisu -->
        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">
                Zapisz ustawienia
            </button>
        </div>
    </div>
</form>
@endsection
