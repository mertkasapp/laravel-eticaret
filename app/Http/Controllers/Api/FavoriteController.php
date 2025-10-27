<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize("viewAny", Favorite::class);

        $favorites = Favorite::where("user_id", $request->user()->id)
            ->with("product")
            ->get();

        return response()->json([
            "data" => $favorites
        ]);
    }



    public function store(Request $request)
    {
        $request->validate([
            "product_id" => "required|exists:products,id"
        ]);

        $existing = Favorite::where("user_id", $request->user()->id)
            ->where("product_id", $request->product_id)->first();

        if ($existing) {
            return response()->json([
                'message' => 'Bu ürün zaten favorilerinizde!'
            ], 409);
        }

        $favorite = Favorite::create([
            "user_id" => $request->user()->id,
            "product_id" => $request->product_id
        ]);

        return response()->json([
            "message" => "Favoriye Başarılı Bir Şekilde Eklendi",
            'data' => $favorite

        ]);
    }

    public function show(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

 public function destroy(Favorite $favorite)
{
    $this->authorize('delete', $favorite); // Policy kontrolü

    $favorite->delete();

    return response()->json([
        'message' => 'Favoriden çıkartıldı!'
    ]);
}
}
