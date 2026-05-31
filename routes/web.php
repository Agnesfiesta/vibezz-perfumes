<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\AccountController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\XmlImportController;
use App\Http\Controllers\Admin\SettingsController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Shop
Route::get('/sklep', [ShopController::class, 'index'])->name('shop.index');
Route::get('/kategoria/{slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/produkt/{slug}', [ShopController::class, 'product'])->name('shop.product');
Route::get('/szukaj', [ShopController::class, 'search'])->name('shop.search');

// Cart
Route::get('/koszyk', [CartController::class, 'index'])->name('cart.index');
Route::post('/koszyk/dodaj', [CartController::class, 'add'])->name('cart.add');
Route::patch('/koszyk/aktualizuj/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/koszyk/usun/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/koszyk/kupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');
Route::delete('/koszyk/kupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

// Checkout
Route::get('/zamowienie', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/zamowienie', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/zamowienie/sukces/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

// Blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Static Pages
Route::get('/o-nas', [PageController::class, 'about'])->name('pages.about');
Route::get('/kontakt', [PageController::class, 'contact'])->name('pages.contact');
Route::post('/kontakt', [PageController::class, 'contactStore'])->name('pages.contact.store');
Route::get('/regulamin', [PageController::class, 'terms'])->name('pages.terms');
Route::get('/polityka-prywatnosci', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/polityka-cookies', [PageController::class, 'cookies'])->name('pages.cookies');
Route::get('/zwroty-i-reklamacje', [PageController::class, 'returns'])->name('pages.returns');
Route::get('/dostawa-i-platnosci', [PageController::class, 'delivery'])->name('pages.delivery');
Route::get('/faq', [PageController::class, 'faq'])->name('pages.faq');

// Newsletter
Route::post('/newsletter', [HomeController::class, 'newsletterSubscribe'])->name('newsletter.subscribe');

// Reviews
Route::post('/recenzja/{product}', [ShopController::class, 'storeReview'])->name('review.store')->middleware('auth');

// Wishlist
Route::post('/lista-zyczen/{product}', [ShopController::class, 'toggleWishlist'])->name('wishlist.toggle')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/logowanie', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/logowanie', [LoginController::class, 'login']);
    Route::get('/rejestracja', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/rejestracja', [RegisterController::class, 'register']);
});

Route::post('/wyloguj', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Account Routes (Authenticated)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('konto')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'index'])->name('index');
    Route::get('/edycja', [AccountController::class, 'edit'])->name('edit');
    Route::put('/edycja', [AccountController::class, 'update'])->name('update');
    Route::get('/haslo', [AccountController::class, 'password'])->name('password');
    Route::put('/haslo', [AccountController::class, 'updatePassword'])->name('password.update');
    Route::get('/zamowienia', [AccountController::class, 'orders'])->name('orders');
    Route::get('/zamowienia/{order}', [AccountController::class, 'orderDetail'])->name('orders.show');
    Route::get('/lista-zyczen', [AccountController::class, 'wishlist'])->name('wishlist');
    Route::delete('/lista-zyczen/{wishlist}', [AccountController::class, 'removeWishlist'])->name('wishlist.remove');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('produkty', AdminProductController::class)->parameters(['produkty' => 'product']);

    // Categories
    Route::resource('kategorie', AdminCategoryController::class)->parameters(['kategorie' => 'category']);

    // Orders
    Route::get('/zamowienia', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/zamowienia/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/zamowienia/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/zamowienia/{order}/faktura', [AdminOrderController::class, 'invoice'])->name('orders.invoice');

    // Customers
    Route::get('/klienci', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/klienci/{user}', [CustomerController::class, 'show'])->name('customers.show');

    // Blog
    Route::resource('blog', AdminBlogController::class);

    // XML Import
    Route::get('/import-xml', [XmlImportController::class, 'index'])->name('xml-import.index');
    Route::post('/import-xml', [XmlImportController::class, 'import'])->name('xml-import.import');

    // Settings
    Route::get('/ustawienia', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/ustawienia', [SettingsController::class, 'update'])->name('settings.update');

    // Reviews
    Route::get('/recenzje', [DashboardController::class, 'reviews'])->name('reviews.index');
    Route::patch('/recenzje/{review}/approve', [DashboardController::class, 'approveReview'])->name('reviews.approve');
    Route::delete('/recenzje/{review}', [DashboardController::class, 'deleteReview'])->name('reviews.delete');

    // Newsletter
    Route::get('/newsletter', [DashboardController::class, 'newsletter'])->name('newsletter.index');
    Route::delete('/newsletter/{newsletter}', [DashboardController::class, 'deleteNewsletter'])->name('newsletter.delete');

    // Messages
    Route::get('/wiadomosci', [DashboardController::class, 'messages'])->name('messages.index');
    Route::get('/wiadomosci/{message}', [DashboardController::class, 'showMessage'])->name('messages.show');
    Route::delete('/wiadomosci/{message}', [DashboardController::class, 'deleteMessage'])->name('messages.delete');
});
