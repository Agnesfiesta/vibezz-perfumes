<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\OrderConfirmation;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Twój koszyk jest pusty.');
        }

        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $price = $product->getCurrentPrice();
                $cartItems[] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $price,
                    'quantity' => $item['quantity'],
                    'total' => $price * $item['quantity'],
                ];
                $subtotal += $price * $item['quantity'];
            }
        }

        $coupon = session()->get('coupon');
        $discount = 0;
        $shippingCost = $subtotal >= 299 ? 0 : 14.99;

        if ($coupon) {
            $couponModel = Coupon::where('code', $coupon['code'])->first();
            if ($couponModel && $couponModel->isValid()) {
                $discount = $couponModel->getDiscountAmount($subtotal);
                if ($couponModel->isFreeShipping()) {
                    $shippingCost = 0;
                }
            }
        }

        $total = $subtotal - $discount + $shippingCost;

        return view('frontend.checkout', compact('cartItems', 'subtotal', 'discount', 'shippingCost', 'total', 'coupon'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:10'],
            'shipping_method' => ['required', 'in:inpost_paczkomat,inpost_kurier,dpd_kurier'],
            'payment_method' => ['required', 'in:przelewy24,blik,przelew_tradycyjny,za_pobraniem'],
            'notes' => ['nullable', 'string', 'max:500'],
            'terms' => ['required', 'accepted'],
        ], [
            'name.required' => 'Imię i nazwisko jest wymagane.',
            'email.required' => 'Adres e-mail jest wymagany.',
            'phone.required' => 'Numer telefonu jest wymagany.',
            'address.required' => 'Adres jest wymagany.',
            'city.required' => 'Miasto jest wymagane.',
            'postal_code.required' => 'Kod pocztowy jest wymagany.',
            'shipping_method.required' => 'Wybierz metodę dostawy.',
            'payment_method.required' => 'Wybierz metodę płatności.',
            'terms.accepted' => 'Musisz zaakceptować regulamin.',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Koszyk jest pusty.');
        }

        // Calculate totals
        $subtotal = 0;
        $items = [];

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $price = $product->getCurrentPrice();
                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'quantity' => $item['quantity'],
                    'price' => $price,
                    'total' => $price * $item['quantity'],
                ];
                $subtotal += $price * $item['quantity'];
            }
        }

        $shippingCosts = [
            'inpost_paczkomat' => 12.99,
            'inpost_kurier' => 16.99,
            'dpd_kurier' => 14.99,
        ];

        $shippingCost = $subtotal >= 299 ? 0 : ($shippingCosts[$validated['shipping_method']] ?? 14.99);
        $discount = 0;
        $couponCode = null;

        $coupon = session()->get('coupon');
        if ($coupon) {
            $couponModel = Coupon::where('code', $coupon['code'])->first();
            if ($couponModel && $couponModel->isValid()) {
                $discount = $couponModel->getDiscountAmount($subtotal);
                $couponCode = $couponModel->code;
                if ($couponModel->isFreeShipping()) {
                    $shippingCost = 0;
                }
                $couponModel->incrementUsage();
            }
        }

        $total = $subtotal - $discount + $shippingCost;

        // Create order
        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => Order::generateOrderNumber(),
            'status' => 'new',
            'payment_status' => 'pending',
            'payment_method' => $validated['payment_method'],
            'shipping_method' => $validated['shipping_method'],
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'discount' => $discount,
            'total' => $total,
            'coupon_code' => $couponCode,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'postal_code' => $validated['postal_code'],
            'country' => 'Polska',
            'notes' => $validated['notes'],
        ]);

        foreach ($items as $item) {
            OrderItem::create(array_merge($item, ['order_id' => $order->id]));

            // Decrease stock
            Product::where('id', $item['product_id'])->decrement('stock', $item['quantity']);
        }

        // Clear cart and coupon
        session()->forget(['cart', 'coupon']);

        // Send confirmation email
        try {
            Mail::to($order->email)->send(new OrderConfirmation($order));
        } catch (\Exception $e) {
            // Log error but don't fail the order
            \Log::error('Failed to send order confirmation: ' . $e->getMessage());
        }

        return redirect()->route('checkout.success', $order)
            ->with('success', 'Zamówienie zostało złożone pomyślnie!');
    }

    public function success(Order $order)
    {
        return view('frontend.checkout-success', compact('order'));
    }
}
