<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with("category")->paginate(10);

        return response()->json([
            "product" => $products
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize("create", Product::class);

        $request->validate([
            "name" => "required|string|max:255",
            "description" => "required|string",
            "image" => "required|string",
            "price" => "required|numeric|min:0",
            "slug" => "required|unique:products,slug",
            "category_id" => "required|exists:categories,id",
        ]);

        $product = Product::create([
            "name" => $request->name,
            "description" => $request->description,
            "image" => $request->image,
            "price" => $request->price,
            "slug" => $request->slug,
            "category_id" => $request->category_id
        ]);

        return response()->json([
            "message" => "Ürün Başarılı Bir Şekilde Eklendi",
            "product" => $product
        ], 201);
    }

    public function show(string $id)
    {
        //
    }

    public function update(Request $request, Product $product)
    {
        $this->authorize("update", $product);
        $request->validate([
            "name" => "required|string|max:255",
            "description" => "required|string",
            "image" => "required|string",
            "price" => "required|numeric|min:0",
            "slug" => "required|string|unique:products,slug," . $product->id,
            "category_id" => "required|exists:categories,id",
        ]);

        $product->update([
            "name" => $request->name,
            "description" => $request->description,
            "image" => $request->image,
            "price" => $request->price,
            "slug" => $request->slug,
            "category_id" => $request->category_id
        ]);

        return response()->json([
            "message" => "Güncelleme İşlemi Başarılı Bir Şekilde Gerçekleşti",
            "product" => $product
        ], 200);
    }

    public function destroy(Product $product)
    {
        $this->authorize("delete",$product);
        $product->delete();
        return response()->json([
            "message"=>"Silme İşlemi Başarılı Bir Şekilde Gerçekleşti"
        ]);
    }
}
