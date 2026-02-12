<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * CategoryController handles category operations.
 * 
 * Why no Service class?
 * - Simple CRUD operations
 * - Direct Eloquent queries are clean and readable
 * - No complex business logic or multi-model coordination
 * - Adding a service layer here would be over-engineering
 */
class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     *
     * @return AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
        $categories = Category::orderBy('name')->get();

        return CategoryResource::collection($categories);
    }

    /**
     * Display a specific category.
     *
     * @param Category $category
     * @return CategoryResource
     */
    public function show(Category $category): CategoryResource
    {
        return new CategoryResource($category);
    }
}