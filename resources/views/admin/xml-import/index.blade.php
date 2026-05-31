@extends('layouts.admin')

@section('title', 'Import XML')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Import produktów z XML</h2>
    <p class="text-sm text-gray-500 mt-1">Zaimportuj produkty z pliku XML od dostawcy</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Formularz importu -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Załaduj plik XML</h3>

        <form method="POST" action="{{ route('admin.xml-import.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="space-y-4">
                <div>
                    <label for="xml_file" class="block text-sm font-medium text-gray-700 mb-1">Plik XML *</label>
                    <input type="file" name="xml_file" id="xml_file" accept=".xml" required
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    @error('xml_file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    <p class="mt-2 text-xs text-gray-500">Akceptowane formaty: .xml (maksymalny rozmiar: 10MB)</p>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        Rozpocznij import
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Wyniki ostatniego importu -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Wyniki ostatniego importu</h3>

        @if(isset($lastImport) && $lastImport)
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-sm text-gray-600">Data importu:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $lastImport['date'] ?? '-' }}</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                    <span class="text-sm text-green-700">Dodane produkty:</span>
                    <span class="text-sm font-bold text-green-800">{{ $lastImport['added'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                    <span class="text-sm text-blue-700">Zaktualizowane:</span>
                    <span class="text-sm font-bold text-blue-800">{{ $lastImport['updated'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                    <span class="text-sm text-yellow-700">Pominięte:</span>
                    <span class="text-sm font-bold text-yellow-800">{{ $lastImport['skipped'] ?? 0 }}</span>
                </div>
                @if(isset($lastImport['errors']) && $lastImport['errors'] > 0)
                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                        <span class="text-sm text-red-700">Błędy:</span>
                        <span class="text-sm font-bold text-red-800">{{ $lastImport['errors'] }}</span>
                    </div>
                @endif
            </div>
        @else
            <div class="text-center py-8">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-sm text-gray-500">Brak wcześniejszych importów</p>
            </div>
        @endif
    </div>
</div>

<!-- Instrukcje -->
<div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Instrukcja formatu XML</h3>
    <div class="prose prose-sm text-gray-600">
        <p>Plik XML powinien zawierać następujące dane dla każdego produktu:</p>
        <ul class="list-disc list-inside space-y-1 mt-2">
            <li><strong>name</strong> - nazwa produktu</li>
            <li><strong>sku</strong> - unikalny kod produktu</li>
            <li><strong>price</strong> - cena brutto</li>
            <li><strong>stock</strong> - stan magazynowy</li>
            <li><strong>description</strong> - opis produktu</li>
            <li><strong>category</strong> - kategoria</li>
            <li><strong>brand</strong> - marka (opcjonalnie)</li>
            <li><strong>volume</strong> - pojemność w ml (opcjonalnie)</li>
        </ul>
    </div>
</div>
@endsection
