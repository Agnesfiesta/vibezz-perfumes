@extends('layouts.admin')

@section('title', 'Klient: ' . $customer->name)

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Klient: {{ $customer->name }}</h2>
    <a href="{{ route('admin.customers.index') }}" class="text-sm text-gray-600 hover:text-gray-800">
        &larr; Powrót do listy
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Statystyki klienta -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                <span class="text-xl font-bold text-blue-700">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
            </div>
            <div>
                <h3 class="font-semibold text-gray-900">{{ $customer->name }}</h3>
                <p class="text-sm text-gray-500">{{ $customer->email }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <p class="text-sm text-gray-500">Liczba zamówień</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ $customer->orders_count ?? $customer->orders->count() }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <p class="text-sm text-gray-500">Łączna kwota zamówień</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($totalSpent ?? 0, 2, ',', ' ') }} zł</p>
    </div>
</div>

<!-- Informacje -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Dane klienta</h3>
        <div class="space-y-3 text-sm">
            <div>
                <span class="text-gray-500">Imię i nazwisko:</span>
                <p class="font-medium text-gray-900">{{ $customer->name }}</p>
            </div>
            <div>
                <span class="text-gray-500">E-mail:</span>
                <p class="font-medium text-gray-900">{{ $customer->email }}</p>
            </div>
            <div>
                <span class="text-gray-500">Data rejestracji:</span>
                <p class="font-medium text-gray-900">{{ $customer->created_at->format('d.m.Y H:i') }}</p>
            </div>
            @if($customer->phone)
                <div>
                    <span class="text-gray-500">Telefon:</span>
                    <p class="font-medium text-gray-900">{{ $customer->phone }}</p>
                </div>
            @endif
        </div>
    </div>

    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Ostatnie zamówienia</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nr zamówienia</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kwota</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($customer->orders ?? [] as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ number_format($order->total, 2, ',', ' ') }} zł</td>
                            <td class="px-4 py-3 text-sm">
                                @switch($order->status)
                                    @case('new')
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Nowe</span>
                                        @break
                                    @case('processing')
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">W realizacji</span>
                                        @break
                                    @case('shipped')
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">Wysłane</span>
                                        @break
                                    @case('delivered')
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Dostarczone</span>
                                        @break
                                    @case('cancelled')
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Anulowane</span>
                                        @break
                                    @default
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ $order->status }}</span>
                                @endswitch
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $order->created_at->format('d.m.Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">Brak zamówień</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
