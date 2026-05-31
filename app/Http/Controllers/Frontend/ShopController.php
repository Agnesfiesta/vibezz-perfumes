<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with('category');

        // Filters
        if ($request->filled('kategoria')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->kategoria));
        }

        if ($request->filled('cena_min')) {
            $query->where('price', '>=', $request->cena_min);
        }

        if ($request->filled('cena_max')) {
            $query->where('price', '<=', $request->cena_max);
        }

        if ($request->filled('plec')) {
            $query->where('gender', $request->plec);
        }

        if ($request->filled('promocja')) {
            $query->onSale();
        }

        if ($request->filled('nowosci')) {
            $query->new();
        }

        // Sorting
        $sort = $request->get('sortuj', 'najnowsze');
        match($sort) {
            'cena_rosnaco' => $query->orderBy('price', 'asc'),
            'cena_malejaco' => $query->orderBy('price', 'desc'),
            'nazwa_az' => $query->orderBy('name', 'asc'),
            'nazwa_za' => $query->orderBy('name', 'desc'),
            'popularne' => $query->withCount('approvedReviews')->orderBy('approved_reviews_count', 'desc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::active()->ordered()->withCount('activeProducts')->get();

        return view('frontend.shop', compact('products', 'categories'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->active()->firstOrFail();
        $products = Product::active()
            ->where('category_id', $category->id)
            ->with('category')
            ->latest()
            ->paginate(12);

        $categories = Category::active()->ordered()->withCount('activeProducts')->get();

        return view('frontend.shop', compact('products', 'categories', 'category'));
    }

    public function product($slug)
    {
        $product = Product::where('slug', $slug)->active()->firstOrFail();
        $reviews = $product->approvedReviews()->with('user')->latest()->get();
        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        $inWishlist = false;
        if (Auth::check()) {
            $inWishlist = Wishlist::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->exists();
        }

        return view('frontend.product', compact('product', 'reviews', 'relatedProducts', 'inWishlist'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $products = Product::active()
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('brand', 'like', "%{$query}%");
            })
            ->with('category')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::active()->ordered()->withCount('activeProducts')->get();

        return view('frontend.shop', compact('products', 'categories', 'query'));
    }

    public function storeReview(Request $request, Product $product)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'rating.required' => 'Ocena jest wymagana.',
            'content.required' => 'Treść recenzji jest wymagana.',
            'content.min' => 'Recenzja musi mieć minimum 10 znaków.',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'rating' => $validated['rating'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_approved' => false,
        ]);

        return back()->with('success', 'Dziękujemy za recenzję! Zostanie opublikowana po weryfikacji.');
    }

    public function toggleWishlist(Product $product)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            return back()->with('success', 'Produkt usunięty z listy życzeń.');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Produkt dodany do listy życzeń.');
    }
}
