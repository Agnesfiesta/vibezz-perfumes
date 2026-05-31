@extends('layouts.admin')

@section('title', 'Zamówienia')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Zamówienia</h2>
</div>

<!-- Filtry -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Szukaj po numerze zamówienia, kliencie..."
                class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div class="sm:w-48">
            <select name="status" class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">Wszystkie statusy</option>
                <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>Nowe</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>W realizacji</option>
                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Wysłane</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Dostarczone</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Anulowane</option>
            </select>
        </div>
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-lg hover:bg-gray-900 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            Filtruj
        </button>
    </form>
</div>

<!-- Tabela zamówień -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nr zamówienia</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Klient</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kwota</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Płatność</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Akcje</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($orders ?? [] as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $order->order_number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            <div>{{ $order->user->name ?? $order->shipping_name }}</div>
                            <div class="text-xs text-gray-500">{{ $order->user->email ?? $order->shipping_email ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-700">{{ number_format($order->total, 2, ',', ' ') }} zł</td>
                        <td class="px-6 py-4 text-sm">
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
                        <td class="px-6 py-4 text-sm">
                            @if($order->payment_status == 'paid')
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Opłacone</span>
                            @elseif($order->payment_status == 'pending')
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Oczekuje</span>
                            @elseif($order->payment_status == 'failed')
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Nieudana</span>
                            @else
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ $order->payment_status ?? '-' }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center px-3 py-1.5 text-sm text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Szczegóły
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">Brak zamówień</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($orders) && $orders->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $orders->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
