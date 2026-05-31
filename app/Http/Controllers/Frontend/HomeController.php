<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Newsletter;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::active()->ordered()->get();
        $featuredProducts = Product::active()->featured()->with('category')->take(8)->get();
        $newProducts = Product::active()->new()->with('category')->take(4)->get();
        $saleProducts = Product::active()->onSale()->with('category')->take(4)->get();
        $reviews = Review::approved()->with(['user', 'product'])->latest()->take(6)->get();
        $blogPosts = BlogPost::published()->recent()->take(3)->get();

        return view('frontend.home', compact(
            'categories',
            'featuredProducts',
            'newProducts',
            'saleProducts',
            'reviews',
            'blogPosts'
        ));
    }

    public function newsletterSubscribe(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'unique:newsletters,email'],
        ], [
            'email.required' => 'Podaj adres e-mail.',
            'email.email' => 'Podaj prawidłowy adres e-mail.',
            'email.unique' => 'Ten adres e-mail jest już zapisany do newslettera.',
        ]);

        Newsletter::create([
            'email' => $request->email,
            'is_active' => true,
        ]);

        return back()->with('success', 'Dziękujemy za zapisanie się do newslettera! Otrzymasz 10% rabatu na pierwsze zakupy.');
    }
}
