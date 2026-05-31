<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class XmlImportController extends Controller
{
    public function index()
    {
        $lastImport = session()->get('last_xml_import');
        return view('admin.xml-import.index', compact('lastImport'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'xml_file' => ['required', 'file', 'mimes:xml', 'max:10240'],
        ], [
            'xml_file.required' => 'Plik XML jest wymagany.',
            'xml_file.mimes' => 'Plik musi być w formacie XML.',
            'xml_file.max' => 'Plik nie może być większy niż 10MB.',
        ]);

        try {
            $xml = simplexml_load_file($request->file('xml_file')->getRealPath());
            $imported = 0;
            $updated = 0;
            $errors = 0;

            foreach ($xml->product as $item) {
                try {
                    $sku = (string) $item->sku;
                    $product = Product::where('sku', $sku)->first();

                    $data = [
                        'name' => (string) $item->name,
                        'slug' => Str::slug((string) $item->name),
                        'description' => (string) $item->description,
                        'price' => (float) $item->price,
                        'sale_price' => !empty((string) $item->sale_price) ? (float) $item->sale_price : null,
                        'sku' => $sku,
                        'stock' => (int) $item->stock,
                        'volume' => (string) $item->volume,
                        'brand' => (string) $item->brand,
                        'is_active' => true,
                    ];

                    if (!empty((string) $item->category)) {
                        $category = Category::firstOrCreate(
                            ['slug' => Str::slug((string) $item->category)],
                            ['name' => (string) $item->category, 'is_active' => true]
                        );
                        $data['category_id'] = $category->id;
                    }

                    if ($product) {
                        $product->update($data);
                        $updated++;
                    } else {
                        if (!isset($data['category_id'])) {
                            $data['category_id'] = Category::first()->id;
                        }
                        Product::create($data);
                        $imported++;
                    }
                } catch (\Exception $e) {
                    $errors++;
                }
            }

            $result = [
                'imported' => $imported,
                'updated' => $updated,
                'errors' => $errors,
                'date' => now()->format('d.m.Y H:i'),
            ];

            session()->put('last_xml_import', $result);

            return back()->with('success', "Import zakończony: {$imported} dodanych, {$updated} zaktualizowanych, {$errors} błędów.");
        } catch (\Exception $e) {
            return back()->with('error', 'Błąd parsowania pliku XML: ' . $e->getMessage());
        }
    }
}
