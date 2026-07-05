<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use App\Models\JokiProduct;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('status', 'active')->latest()->get();

        return $this->success(ProductResource::collection($products), 'Daftar produk');
    }

    public function show($id)
    {
        $product = Product::where('status', 'active')->findOrFail($id);

        return $this->success(new ProductResource($product), 'Detail produk');
    }

    public function topupProducts()
    {
        $products = Product::where('status', 'active')
            ->where('category', 'Topup Diamond')
            ->latest()
            ->get();

        return $this->success(ProductResource::collection($products), 'Paket diamond');
    }

    public function jokiProducts()
    {
        $products = JokiProduct::all()->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'icon_class' => $product->icon_class,
                'logo' => $product->logo_url,
                'created_at' => $product->created_at,
                'updated_at' => $product->updated_at,
            ];
        });

        return $this->success($products, 'Paket jasa joki');
    }
}
