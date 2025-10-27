<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function calculateTotal(Cart $cart, $coupon = null)
    {
        $total = $cart->cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        if ($coupon && $coupon->is_active) {
            $total -= $coupon->discount_amount;
            $total = max($total, 0);
        }

        return $total;
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        $cart->load('cartItems.product');
        $total = $this->calculateTotal($cart);

        return response()->json([
            'cart' => $cart,
            'total' => $total
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Cart::class);

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'sometimes|integer|min:1'
        ]);

        $user = $request->user();
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        $cartItem = $cart->cartItems()->where('product_id', $request->product_id)->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity ?? 1;
            $cartItem->save();
        } else {
            $cart->cartItems()->create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity ?? 1,
                'price' => Product::find($request->product_id)->price
            ]);
        }

        $total = $this->calculateTotal($cart);

        return response()->json([
            'message' => 'Ürün sepete eklendi!',
            'cart' => $cart->load('cartItems.product'),
            'total' => $total
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $user = $request->user();
        $cart = Cart::where('user_id', $user->id)->firstOrFail();
        $cartItem = $cart->cartItems()->where('product_id', $request->product_id)->firstOrFail();

        $this->authorize('update', $cart);

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        $total = $this->calculateTotal($cart);

        return response()->json([
            'message' => 'Ürün miktarı güncellendi!',
            'cartItem' => $cartItem->load('product'),
            'total' => $total
        ]);
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = $request->user();
        $cart = Cart::where('user_id', $user->id)->firstOrFail();
        $cartItem = $cart->cartItems()->where('product_id', $request->product_id)->firstOrFail();

        $this->authorize('delete', $cart);

        $cartItem->delete();
        $total = $this->calculateTotal($cart);

        return response()->json([
            'message' => 'Ürün sepette çıkarıldı!',
            'total' => $total
        ]);
    }
}
