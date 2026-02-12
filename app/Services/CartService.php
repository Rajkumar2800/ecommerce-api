<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * CartService handles complex cart operations.
 * 
 * Why a Service class?
 * - Cart operations involve business rules (stock validation, price capturing)
 * - Multiple models interaction (Cart, CartItem, Product)
 * - Reusable logic across different entry points
 * - Keeps controllers thin and focused on HTTP concerns
 */
class CartService
{
    /**
     * Get or create a cart for the user.
     *
     * @param User $user
     * @return Cart
     */
    public function getOrCreateCart(User $user): Cart
    {
        return Cart::firstOrCreate(
            ['user_id' => $user->id]
        );
    }

    /**
     * Add a product to the cart.
     *
     * @param User $user
     * @param int $productId
     * @param int $quantity
     * @return Cart
     * @throws \Exception
     */
    public function addToCart(User $user, int $productId, int $quantity): Cart
    {
        $product = Product::findOrFail($productId);

        // Business Rule: Check stock availability
        if (!$product->hasStock($quantity)) {
            throw new \Exception("Insufficient stock. Available: {$product->stock_quantity}");
        }

        $cart = $this->getOrCreateCart($user);

        // Check if product already exists in cart
        $cartItem = $cart->items()->where('product_id', $productId)->first();

        if ($cartItem) {
            // Update existing item
            $newQuantity = $cartItem->quantity + $quantity;
            
            if (!$product->hasStock($newQuantity)) {
                throw new \Exception("Insufficient stock. Available: {$product->stock_quantity}");
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // Create new cart item
            // Store current price to maintain price history
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'quantity' => $quantity,
                'price_at_add' => $product->price,
            ]);
        }

        // Refresh cart with items
        return $cart->load('items.product.category');
    }

    /**
     * Update cart item quantity.
     *
     * @param User $user
     * @param int $cartItemId
     * @param int $quantity
     * @return Cart
     * @throws \Exception
     */
    public function updateCartItem(User $user, int $cartItemId, int $quantity): Cart
    {
        $cart = $this->getOrCreateCart($user);

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('id', $cartItemId)
            ->firstOrFail();

        // Business Rule: Validate stock for new quantity
        if (!$cartItem->product->hasStock($quantity)) {
            throw new \Exception("Insufficient stock. Available: {$cartItem->product->stock_quantity}");
        }

        $cartItem->update(['quantity' => $quantity]);

        return $cart->load('items.product.category');
    }

    /**
     * Remove item from cart.
     *
     * @param User $user
     * @param int $cartItemId
     * @return Cart
     */
    public function removeFromCart(User $user, int $cartItemId): Cart
    {
        $cart = $this->getOrCreateCart($user);

        CartItem::where('cart_id', $cart->id)
            ->where('id', $cartItemId)
            ->delete();

        return $cart->load('items.product.category');
    }

    /**
     * Clear all items from cart.
     *
     * @param User $user
     * @return void
     */
    public function clearCart(User $user): void
    {
        $cart = $this->getOrCreateCart($user);
        $cart->items()->delete();
    }

    /**
     * Get user's cart with all items.
     *
     * @param User $user
     * @return Cart
     */
    public function getCart(User $user): Cart
    {
        $cart = $this->getOrCreateCart($user);
        return $cart->load('items.product.category');
    }
}