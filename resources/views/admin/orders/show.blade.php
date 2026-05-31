@extends('layouts.admin')

@section('title', 'Zamówienie #' . $order->order_number)

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Zamówienie #{{ $order->order_number }}</h2>
        <p class="text-sm text-gray-500 mt-1">Złożone: {{ $order->created_at->format('d.m.Y H:i') }}</p>
    </div>
    <div class="mt-3 sm:mt-0 flex gap-3">
        <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-lg hover:bg-gray-900 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Drukuj fakturę
        </a>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-600 hover:text-gray-800 self-center">
            &larr; Powrót do listy
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Główna sekcja -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Aktualizacja statusu -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Status zamówienia</h3>
            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="flex items-end gap-4">
                @csrf
                @method('PUT')
                <div class="flex-1">
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Zmień status</label>
                    <select name="status" id="status" class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="new" {{ $order->status == 'new' ? 'selected' : '' }}>Nowe</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>W realizacji</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Wysłane</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Dostarczone</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Anulowane</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                    Zaktualizuj
                </button>
            </form>
        </div>

        <!-- Pozycje zamówienia -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800">Pozycje zamówienia</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produkt</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cena</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ilość</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Suma</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($order->items as $item)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($item->product && $item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product_name }}" class="w-10 h-10 object-cover rounded-lg">
                                        @else
                                            <div class="w-10 h-10 bg-gray-200 rounded-lg"></div>
                                        @endif
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $item->product_name }}</div>
                                            @if($item->product)
                                                <div class="text-xs text-gray-500">SKU: {{ $item->product->sku }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ number_format($item->price, 2, ',', ' ') }} zł</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $item->quantity }}</td>
                                <td class="px-6 py-4 text-sm text-right font-medium text-gray-900">{{ number_format($item->price * $item->quantity, 2, ',', ' ') }} zł</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Podsumowanie kwot -->
            <div class="p-6 border-t border-gray-100 bg-gray-50">
                <div class="max-w-xs ml-auto space-y-2">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Produkty:</span>
                        <span>{{ number_format($order->subtotal ?? $order->total - ($order->shipping_cost ?? 0), 2, ',', ' ') }} zł</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Dostawa:</span>
                        <span>{{ number_format($order->shipping_cost ?? 0, 2, ',', ' ') }} zł</span>
                    </div>
                    @if($order->discount ?? 0 > 0)
                        <div class="flex justify-between text-sm text-green-600">
                            <span>Rabat:</span>
                            <span>-{{ number_format($order->discount, 2, ',', ' ') }} zł</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-base font-bold text-gray-900 pt-2 border-t border-gray-200">
                        <span>Razem:</span>
                        <span>{{ number_format($order->total, 2, ',', ' ') }} zł</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dane klienta -->
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Dane klienta</h3>
            <div class="space-y-3 text-sm">
                <div>
                    <span class="text-gray-500">Imię i nazwisko:</span>
                    <p class="font-medium text-gray-900">{{ $order->user->name ?? $order->shipping_name }}</p>
                </div>
                <div>
                    <span class="text-gray-500">E-mail:</span>
                    <p class="font-medium text-gray-900">{{ $order->user->email ?? $order->shipping_email ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-gray-500">Telefon:</span>
                    <p class="font-medium text-gray-900">{{ $order->shipping_phone ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Adres dostawy</h3>
            <div class="text-sm text-gray-700 space-y-1">
                <p>{{ $order->shipping_name }}</p>
                <p>{{ $order->shipping_address }}</p>
                <p>{{ $order->shipping_postal_code }} {{ $order->shipping_city }}</p>
                @if($order->shipping_country)
                    <p>{{ $order->shipping_country }}</p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informacje o płatności</h3>
            <div class="space-y-3 text-sm">
                <div>
                    <span class="text-gray-500">Metoda płatności:</span>
                    <p class="font-medium text-gray-900">{{ $order->payment_method ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-gray-500">Status płatności:</span>
                    <p class="mt-1">
                        @if($order->payment_status == 'paid')
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Opłacone</span>
                        @elseif($order->payment_status == 'pending')
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Oczekuje</span>
                        @elseif($order->payment_status == 'failed')
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Nieudana</span>
                        @else
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ $order->payment_status ?? '-' }}</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
