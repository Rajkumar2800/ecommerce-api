<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;


class CartService
{

    public function getOrCreateCart(User $user): Cart
    {
        return Cart::firstOrCreate(
            ['user_id' => $user->id]
        );
    }

    public function addToCart(User $user, int $productId, int $quantity): Cart
    {
        $product = Product::findOrFail($productId);

        if (!$product->hasStock($quantity)) {
            throw new \Exception("Insufficient stock. Available: {$product->stock_quantity}");
        }

        $cart = $this->getOrCreateCart($user);

        $cartItem = $cart->items()->where('product_id', $productId)->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;
            
            if (!$product->hasStock($newQuantity)) {
                throw new \Exception("Insufficient stock. Available: {$product->stock_quantity}");
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'quantity' => $quantity,
                'price_at_add' => $product->price,
            ]);
        }

        return $cart->load('items.product.category');
    }

    public function updateCartItem(User $user, int $cartItemId, int $quantity): Cart
    {
        $cart = $this->getOrCreateCart($user);

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('id', $cartItemId)
            ->firstOrFail();

        if (!$cartItem->product->hasStock($quantity)) {
            throw new \Exception("Insufficient stock. Available: {$cartItem->product->stock_quantity}");
        }

        $cartItem->update(['quantity' => $quantity]);

        return $cart->load('items.product.category');
    }

    public function removeFromCart(User $user, int $cartItemId): Cart
    {
        $cart = $this->getOrCreateCart($user);

        CartItem::where('cart_id', $cart->id)
            ->where('id', $cartItemId)
            ->delete();

        return $cart->load('items.product.category');
    }

    public function clearCart(User $user): void
    {
        $cart = $this->getOrCreateCart($user);
        $cart->items()->delete();
    }

    public function getCart(User $user): Cart
    {
        $cart = $this->getOrCreateCart($user);
        return $cart->load('items.product.category');
    }
}