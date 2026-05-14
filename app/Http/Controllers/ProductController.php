<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * GET /api/products
     */
    public function index()
    {
        $products = Product::all();

        return $products->map(function ($product) {
            $product->final_price = $this->calculatePrice($product, true);
            return $product;
        });
    }

    /**
     * POST /api/products
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'category' => 'required|string',
        ]);

        return Product::create($validated);
    }

    /**
     * GET /api/products/{id}
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        $product->final_price = $this->calculatePrice($product, true);

        return $product;
    }

    /**
     * PUT /api/products/{id}
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string',
            'description' => 'sometimes|required|string',
            'price' => 'sometimes|required|numeric',
            'category' => 'sometimes|required|string',
        ]);

        $product->update($validated);

        $product->final_price = $this->calculatePrice($product, true);

        return $product;
    }

    /**
     * DELETE /api/products/{id}
     */
    public function destroy($id)
    {
        Product::destroy($id);

        return response()->json([
            'message' => 'Product deleted successfully'
        ]);
    }

    /**
     * SIMPLE PRICING LOGIC (NO SERVICE)
     */
    private function calculatePrice($product, bool $isSpecialCustomer = false)
    {
        $price = $product->price;

        // category discount
        if ($product->category === 'electronics') {
            $price -= $price * 0.05;
        }

        // special customer discount
        if ($isSpecialCustomer) {
            $price -= $price * 0.10;
        }

        return round($price, 2);
    }
}