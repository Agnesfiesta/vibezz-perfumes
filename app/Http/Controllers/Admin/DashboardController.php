<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Newsletter;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'orders_count' => Order::count(),
            'orders_today' => Order::whereDate('created_at', today())->count(),
            'revenue_total' => Order::where('payment_status', 'paid')->sum('total'),
            'revenue_month' => Order::where('payment_status', 'paid')->whereMonth('created_at', now()->month)->sum('total'),
            'products_count' => Product::count(),
            'products_low_stock' => Product::where('stock', '<', 10)->count(),
            'customers_count' => User::where('role', 'customer')->count(),
            'reviews_pending' => Review::pending()->count(),
            'messages_unread' => ContactMessage::unread()->count(),
        ];

        $recentOrders = Order::with('user')->latest()->take(10)->get();
        $lowStockProducts = Product::where('stock', '<', 10)->orderBy('stock')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockProducts'));
    }

    public function reviews()
    {
        $reviews = Review::with(['user', 'product'])->latest()->paginate(20);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function approveReview(Review $review)
    {
        $review->update(['is_approved' => true]);
        return back()->with('success', 'Recenzja została zatwierdzona.');
    }

    public function deleteReview(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Recenzja została usunięta.');
    }

    public function newsletter()
    {
        $subscribers = Newsletter::latest()->paginate(30);
        return view('admin.newsletter.index', compact('subscribers'));
    }

    public function deleteNewsletter(Newsletter $newsletter)
    {
        $newsletter->delete();
        return back()->with('success', 'Subskrybent został usunięty.');
    }

    public function messages()
    {
        $messages = ContactMessage::latest()->paginate(20);
        return view('admin.messages.index', compact('messages'));
    }

    public function showMessage(ContactMessage $message)
    {
        $message->update(['is_read' => true]);
        return view('admin.messages.index', compact('message'));
    }

    public function deleteMessage(ContactMessage $message)
    {
        $message->delete();
        return back()->with('success', 'Wiadomość została usunięta.');
    }
}
