<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cart\AddToCartRequest;
use App\Http\Requests\Cart\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;

/**
 * CartController handles cart operations.
 * 
 * Why use CartService?
 * - Cart operations have business logic (stock validation, price capture)
 * - Multiple models involved (Cart, CartItem, Product)
 * - Logic is reusable and testable separately
 * - Keeps controller thin and focused on HTTP
 */
class CartController extends Controller
{
    public function __construct(
        private CartService $cartService
    ) {}

    /**
     * Get user's cart.
     *
     * @return CartResource
     */
    public function index(): CartResource
    {
        $cart = $this->cartService->getCart(auth()->user());

        return new CartResource($cart);
    }

    /**
     * Add product to cart.
     *
     * @param AddToCartRequest $request
     * @return JsonResponse
     */
    public function store(AddToCartRequest $request): JsonResponse
    {
        try {
            $cart = $this->cartService->addToCart(
                auth()->user(),
                $request->product_id,
                $request->quantity
            );

            return response()->json([
                'message' => 'Product added to cart successfully',
                'cart' => new CartResource($cart),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Update cart item quantity.
     *
     * @param UpdateCartItemRequest $request
     * @param int $cartItemId
     * @return JsonResponse
     */
    public function update(UpdateCartItemRequest $request, int $cartItemId): JsonResponse
    {
        try {
            $cart = $this->cartService->updateCartItem(
                auth()->user(),
                $cartItemId,
                $request->quantity
            );

            return response()->json([
                'message' => 'Cart item updated successfully',
                'cart' => new CartResource($cart),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Remove item from cart.
     *
     * @param int $cartItemId
     * @return JsonResponse
     */
    public function destroy(int $cartItemId): JsonResponse
    {
        try {
            $cart = $this->cartService->removeFromCart(
                auth()->user(),
                $cartItemId
            );

            return response()->json([
                'message' => 'Item removed from cart successfully',
                'cart' => new CartResource($cart),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Clear all items from cart.
     *
     * @return JsonResponse
     */
    public function clear(): JsonResponse
    {
        $this->cartService->clearCart(auth()->user());

        return response()->json([
            'message' => 'Cart cleared successfully',
        ]);
    }
}