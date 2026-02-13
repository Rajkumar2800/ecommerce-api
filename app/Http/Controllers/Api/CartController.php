<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cart\AddToCartRequest;
use App\Http\Requests\Cart\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;


class CartController extends Controller
{
    public function __construct(
        private CartService $cartService
    ) {}

    public function index(): CartResource
    {
        $cart = $this->cartService->getCart(auth()->user());

        return new CartResource($cart);
    }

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

    public function clear(): JsonResponse
    {
        $this->cartService->clearCart(auth()->user());

        return response()->json([
            'message' => 'Cart cleared successfully',
        ]);
    }
}