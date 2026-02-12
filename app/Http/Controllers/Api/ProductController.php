<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * ProductController handles product operations.
 * 
 * Why no Service class?
 * - Products are read-only in this API (no complex create/update logic)
 * - Simple query operations with filtering
 * - Eager loading is handled directly in controller
 * - No business rules or calculations needed
 */
class ProductController extends Controller
{
    /**
     * Display a listing of products.
     * 
     * Demonstrates:
     * - Eager loading to prevent N+1 queries
     * - Query filtering
     * - Clean controller code
     *
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Product::query();

        // Eager load category to prevent N+1 problem
        // Without this: 1 query for products + N queries for categories
        // With this: 2 queries total
        $query->with('category');

        // Optional: Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Optional: Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Optional: Filter by stock availability
        if ($request->has('in_stock')) {
            $query->where('stock_quantity', '>', 0);
        }

        $products = $query->orderBy('name')->paginate(15);

        return ProductResource::collection($products);
    }

    /**
     * Display a specific product.
     *
     * @param Product $product
     * @return ProductResource
     */
    public function show(Product $product): ProductResource
    {
        // Eager load relationship
        $product->load('category');

        return new ProductResource($product);
    }
}