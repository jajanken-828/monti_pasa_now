<?php

namespace App\Http\Controllers\eco;

use App\Http\Controllers\Controller;
use App\Models\inv\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EcoStoreController extends Controller
{
    public function index()
    {
        // Load only active products with their images
        $products = Product::where('status', 'Active')
            ->with(['images' => function ($query) {
                // Order by ID (or created_at) – sort_order no longer exists
                $query->orderBy('id', 'asc');
            }])
            ->get()
            ->map(function ($product) {
                // Transform images to include full URL (if needed)
                $images = $product->images->map(function ($image) {
                    return [
                        'id' => $image->id,
                        'url' => asset('storage/' . $image->url), // assuming images are stored in storage
                        'created_at' => $image->created_at,
                    ];
                });

                return [
                    'id' => $product->id,
                    'product_id' => $product->product_id,
                    'sku' => $product->sku,
                    'name' => $product->name,
                    'category' => $product->category,
                    'subcategory' => $product->subcategory,
                    'description' => $product->description,
                    'selling_price' => $product->selling_price,
                    'stock_on_hand' => $product->stock_on_hand,
                    'moq' => $product->moq,
                    'images' => $images,
                ];
            });

        return Inertia::render('Dashboard/ECO/Store', [
            'products' => $products,
        ]);
    }

    // Other methods (show, etc.) remain unchanged – ensure they also avoid sort_order
}