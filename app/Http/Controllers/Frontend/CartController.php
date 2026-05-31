<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $price = $product->getCurrentPrice();
                $cartItems[] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'image' => $product->image,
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
            } else {
                session()->forget('coupon');
            }
        }

        $total = $subtotal - $discount + $shippingCost;

        return view('frontend.cart', compact('cartItems', 'subtotal', 'discount', 'shippingCost', 'total', 'coupon'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Niewystarczająca ilość produktu na stanie.');
        }

        $cart = session()->get('cart', []);
        $id = $product->id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $request->quantity;
        } else {
            $cart[$id] = ['quantity' => $request->quantity];
        }

        session()->put('cart', $cart);

        return back()->with('success', "Produkt \"{$product->name}\" został dodany do koszyka.");
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $product = Product::find($id);
            if ($product && $product->stock >= $request->quantity) {
                $cart[$id]['quantity'] = $request->quantity;
                session()->put('cart', $cart);
            } else {
                return back()->with('error', 'Niewystarczająca ilość na stanie.');
            }
        }

        return back()->with('success', 'Koszyk zaktualizowany.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Produkt usunięty z koszyka.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => ['required', 'string'],
        ], [
            'coupon_code.required' => 'Podaj kod kuponu.',
        ]);

        $coupon = Coupon::where('code', strtoupper($request->coupon_code))->first();

        if (!$coupon || !$coupon->isValid()) {
            return back()->with('error', 'Podany kod kuponu jest nieprawidłowy lub wygasł.');
        }

        session()->put('coupon', [
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value,
        ]);

        return back()->with('success', "Kod kuponu \"{$coupon->code}\" został zastosowany.");
    }

    public function removeCoupon()
    {
        session()->forget('coupon');
        return back()->with('success', 'Kod kuponu został usunięty.');
    }
}
