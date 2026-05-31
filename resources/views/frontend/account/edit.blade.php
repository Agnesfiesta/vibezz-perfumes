@extends('layouts.app')

@section('title', 'Edycja danych - Vibezz Perfumes')

@section('content')
<div class="page-container py-8">
    <!-- Breadcrumbs -->
    <nav class="mb-6 text-sm text-gray-500 dark:text-gray-400">
        <a href="{{ route('home') }}" class="hover:text-primary-600">Strona główna</a>
        <span class="mx-2">/</span>
        <a href="{{ route('account.index') }}" class="hover:text-primary-600">Moje konto</a>
        <span class="mx-2">/</span>
        <span class="text-gray-700 dark:text-gray-300">Edycja danych</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar -->
        <div class="lg:col-span-1">
            @include('frontend.account._sidebar')
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-3">
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                <h1 class="text-xl font-display font-bold text-gray-900 dark:text-white mb-6">Edycja danych osobowych</h1>

                <form action="{{ route('account.update') }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Imię i nazwisko *</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="input-field" required>
                            @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Numer telefonu</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" placeholder="+48" class="input-field">
                            @error('phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Adres (ulica i numer)</label>
                            <input type="text" name="address" id="address" value="{{ old('address', $user->address) }}" class="input-field">
                            @error('address') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Miasto</label>
                            <input type="text" name="city" id="city" value="{{ old('city', $user->city) }}" class="input-field">
                            @error('city') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="postal_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kod pocztowy</label>
                            <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', $user->postal_code) }}" placeholder="00-000" class="input-field">
                            @error('postal_code') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="submit" class="btn-primary px-8 py-2.5 rounded-lg font-semibold">
                            Zapisz zmiany
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
