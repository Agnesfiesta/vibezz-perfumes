@extends('layouts.admin')

@section('title', 'Wiadomości')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Wiadomości kontaktowe</h2>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nadawca</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">E-mail</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Temat</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Akcje</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($messages ?? [] as $message)
                    <tr class="hover:bg-gray-50 {{ !$message->is_read ? 'bg-blue-50/50' : '' }}">
                        <td class="px-6 py-4 text-sm {{ !$message->is_read ? 'font-semibold text-gray-900' : 'text-gray-700' }}">
                            {{ $message->name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <a href="mailto:{{ $message->email }}" class="hover:text-blue-600">{{ $message->email }}</a>
                        </td>
                        <td class="px-6 py-4 text-sm {{ !$message->is_read ? 'font-semibold text-gray-900' : 'text-gray-700' }}">
                            {{ Str::limit($message->subject, 40) }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($message->is_read)
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Przeczytana</span>
                            @else
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Nowa</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $message->created_at->format('d.m.Y H:i') }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @if(!$message->is_read)
                                    <form method="POST" action="{{ route('admin.messages.read', $message) }}">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 text-sm text-green-600 hover:text-green-800 hover:bg-green-50 rounded-lg transition">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Przeczytana
                                        </button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Czy na pewno chcesz usunąć tę wiadomość?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 text-sm text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Usuń
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">Brak wiadomości</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($messages) && $messages->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $messages->links() }}
        </div>
    @endif
</div>
@endsection
