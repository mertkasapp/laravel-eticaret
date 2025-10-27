<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Coupon::class);

        $coupon = Coupon::paginate(10);

        return response()->json([
            "data" => $coupon
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Coupon::class);

        $request->validate([
            "code" => "required|string|max:255|unique:coupons,code",
            "discount_amount" => "required|numeric|min:0",
            "valid_from" => "required|date",
            "valid_to" => "required|date|after_or_equal:valid_from",
            "is_active" => "sometimes|boolean"
        ]);
        $coupon = Coupon::create($request->only([
            'code',
            'discount_amount',
            'valid_from',
            'valid_to',
            'is_active'
        ]));

        return response()->json([
            'message' => 'Kupon başarıyla oluşturuldu!',
            'data' => $coupon
        ], 201);
    }

    public function show(string $id)
    {
        //
    }

    public function update(Request $request, Coupon $coupon)
    {

        $this->authorize('update', $coupon);

        $request->validate([
            "code" => "required|string|max:255|unique:coupons,code," . $coupon->id,
            "discount_amount" => "required|numeric|min:0",
            "valid_from" => "required|date",
            "valid_to" => "required|date|after_or_equal:valid_from",
            "is_active" => "sometimes|boolean"
        ]);

        $coupon->update($request->only([
            'code',
            'discount_amount',
            'valid_from',
            'valid_to',
            'is_active'
        ]));

        return response()->json([
            'message' => 'Kupon başarıyla güncellendi!',
            'data' => $coupon
        ]);
    }

    public function destroy(Coupon $coupon)
    {
        $this->authorize('delete', $coupon);

        $coupon->delete();

        return response()->json([
            'message' => 'Kupon silindi!'
        ]);
    }
}
