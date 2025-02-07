<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponse;

    public function productList()
    {
        try {
            $product = Product::select('title', 'image')->get();
            return $this->success($product, 'All Product List', 200);
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    public function exploreAll()
    {
        try {
            $product = Product::with('category')->get()->map(function ($product) {
                return [
                    'id' => $product->id,
                    'category name' => $product->category->name,
                    'title' => $product->title,
                    'description' => $product->description,
                    'image' => $product->image,
                ];
            });;
            return $this->success($product, 'All Product List', 200);
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
}