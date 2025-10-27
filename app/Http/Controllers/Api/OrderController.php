<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $orders = Order::where('user_id', $user->id)->paginate(10);

        return response()->json([
            'orders' => $orders
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Order::class);

        $request->validate([
            'coupon_code' => 'sometimes|string'
        ]);

        $user = $request->user();

        $cart = Cart::with('cartItems.product')->where('user_id', $user->id)->first();

        if (! $cart || $cart->cartItems->isEmpty()) {
            return response()->json(['message' => 'Sepet boş.'], 400);
        }

        $total = $cart->cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $appliedCoupon = null;

        if ($request->filled('coupon_code')) {
            $coupon = Coupon::where('code', $request->coupon_code)->where('is_active', 1)->first();

            if (! $coupon) {
                return response()->json(['message' => 'Kupon geçersiz veya aktif değil.'], 422);
            }

            $now = Carbon::now();
            if ($coupon->valid_from && Carbon::parse($coupon->valid_from)->gt($now)) {
                return response()->json(['message' => 'Kupon henüz kullanıma açık değil.'], 422);
            }

            if ($coupon->valid_to && Carbon::parse($coupon->valid_to)->lt($now)) {
                return response()->json(['message' => 'Kupon süresi dolmuş.'], 422);
            }

            $total -= $coupon->discount_amount;
            $total = max($total, 0);
            $appliedCoupon = $coupon;
        }

        $order = Order::create([
            'user_id' => $user->id,
            'total' => $total,
            'status' => 'pending'
        ]);

        foreach ($cart->cartItems as $item) {
            $order->orderItems()->create([
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price
            ]);
        }

        $cart->cartItems()->delete();

        return response()->json([
            'message' => 'Sipariş oluşturuldu',
            'order' => $order->load('orderItems'),
            'applied_coupon' => $appliedCoupon
        ], 201);
    }

    public function show(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        return response()->json([
            'order' => $order
        ]);
    }
}
