@extends('layouts.admin')

@section('title', 'Klienci')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Klienci</h2>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Imię i nazwisko</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">E-mail</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Zamówienia</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data rejestracji</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Akcje</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($customers ?? [] as $customer)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-medium text-blue-700">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                                </div>
                                <span class="text-sm font-medium text-gray-900">{{ $customer->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $customer->email }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $customer->orders_count ?? $customer->orders->count() }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $customer->created_at->format('d.m.Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.customers.show', $customer) }}" class="inline-flex items-center px-3 py-1.5 text-sm text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Szczegóły
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">Brak zarejestrowanych klientów</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($customers) && $customers->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $customers->links() }}
        </div>
    @endif
</div>
@endsection
