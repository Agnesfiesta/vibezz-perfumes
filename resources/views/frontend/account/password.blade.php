@extends('layouts.app')

@section('title', 'Zmiana hasła - Vibezz Perfumes')

@section('content')
<div class="page-container py-8">
    <!-- Breadcrumbs -->
    <nav class="mb-6 text-sm text-gray-500 dark:text-gray-400">
        <a href="{{ route('home') }}" class="hover:text-primary-600">Strona główna</a>
        <span class="mx-2">/</span>
        <a href="{{ route('account.index') }}" class="hover:text-primary-600">Moje konto</a>
        <span class="mx-2">/</span>
        <span class="text-gray-700 dark:text-gray-300">Zmiana hasła</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar -->
        <div class="lg:col-span-1">
            @include('frontend.account._sidebar')
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-3">
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                <h1 class="text-xl font-display font-bold text-gray-900 dark:text-white mb-6">Zmiana hasła</h1>

                <form action="{{ route('account.password.update') }}" method="POST" class="space-y-5 max-w-md">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Aktualne hasło *</label>
                        <input type="password" name="current_password" id="current_password" class="input-field" required>
                        @error('current_password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nowe hasło *</label>
                        <input type="password" name="password" id="password" class="input-field" required minlength="8">
                        @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Minimum 8 znaków</p>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Potwierdź nowe hasło *</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="input-field" required minlength="8">
                    </div>

                    <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="submit" class="btn-primary px-8 py-2.5 rounded-lg font-semibold">
                            Zmień hasło
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
