<div x-data="{ show: !localStorage.getItem('cookiesAccepted') }" x-show="show" x-transition class="fixed bottom-0 left-0 right-0 z-50 bg-white dark:bg-gray-800 shadow-2xl border-t border-gray-200 dark:border-gray-700 p-4 md:p-6">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex-1">
            <p class="text-sm text-gray-600 dark:text-gray-300">
                Używamy plików cookies, aby zapewnić najlepsze doświadczenia na naszej stronie. Kontynuując przeglądanie, zgadzasz się na ich użycie.
                <a href="{{ route('pages.cookies') }}" class="text-primary-600 hover:underline">Dowiedz się więcej</a>
            </p>
        </div>
        <div class="flex gap-3">
            <button @click="localStorage.setItem('cookiesAccepted', 'true'); show = false" class="btn-primary btn-sm">
                Akceptuję
            </button>
            <button @click="localStorage.setItem('cookiesAccepted', 'necessary'); show = false" class="btn-secondary btn-sm">
                Tylko niezbędne
            </button>
        </div>
    </div>
</div>
