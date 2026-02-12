<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * OrderService handles complex order placement logic.
 * 
 * Why a Service class?
 * - Order placement is a multi-step transaction
 * - Requires coordination between multiple models (Order, OrderItem, Product, Cart)
 * - Critical business logic: stock management, price locking, atomicity
 * - Database transactions ensure data integrity
 * 
 * Why Database Transactions?
 * Without transactions, if step 3 fails, steps 1-2 are already committed.
 * This could result in: order created but stock not deducted, or
 * stock deducted but order not created. Transactions ensure all-or-nothing.
 */
class OrderService
{
    public function __construct(
        private CartService $cartService
    ) {}

    /**
     * Place an order from user's cart.
     * 
     * This method demonstrates proper transaction usage:
     * 1. Lock products for update (prevents race conditions)
     * 2. Validate stock availability
     * 3. Create order
     * 4. Create order items
     * 5. Deduct stock
     * 6. Clear cart
     * 
     * If ANY step fails, ALL changes are rolled back.
     *
     * @param User $user
     * @return Order
     * @throws \Exception
     */
    public function placeOrder(User $user): Order
    {
        $cart = $this->cartService->getCart($user);

        if ($cart->items->isEmpty()) {
            throw new \Exception('Cart is empty');
        }

        // START TRANSACTION - Critical for data integrity
        return DB::transaction(function () use ($user, $cart) {
            $totalAmount = 0;
            $orderItemsData = [];

            // Step 1: Lock products and validate stock
            // lockForUpdate() prevents other transactions from modifying these rows
            // This prevents two users from buying the last item simultaneously
            foreach ($cart->items as $cartItem) {
                $product = Product::where('id', $cartItem->product_id)
                    ->lockForUpdate() // CRITICAL: Row-level lock
                    ->first();

                if (!$product) {
                    throw new \Exception("Product {$cartItem->product_id} not found");
                }

                // Business Rule: Validate stock availability
                if (!$product->hasStock($cartItem->quantity)) {
                    throw new \Exception(
                        "Insufficient stock for {$product->name}. Available: {$product->stock_quantity}"
                    );
                }

                // Prepare order item data
                // Store current price as historical snapshot
                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $cartItem->quantity,
                    'price_at_purchase' => $product->price, // Price at time of purchase
                ];

                $totalAmount += $product->price * $cartItem->quantity;
            }

            // Step 2: Create order
            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $totalAmount,
                'status' => 'pending',
            ]);

            // Step 3: Create order items and deduct stock
            foreach ($orderItemsData as $itemData) {
                // Create order item
                $order->items()->create($itemData);

                // Deduct stock atomically
                $product = Product::find($itemData['product_id']);
                $product->decreaseStock($itemData['quantity']);
            }

            // Step 4: Clear cart after successful order
            $this->cartService->clearCart($user);

            // Return order with relationships
            return $order->load('items.product.category');
        });
        // END TRANSACTION - If we reach here, all changes are committed
        // If exception is thrown anywhere above, all changes are rolled back
    }

    /**
     * Get user's order history.
     *
     * @param User $user
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUserOrders(User $user)
    {
        return Order::where('user_id', $user->id)
            ->with('items.product.category')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get a specific order for user.
     *
     * @param User $user
     * @param int $orderId
     * @return Order
     */
    public function getUserOrder(User $user, int $orderId): Order
    {
        return Order::where('user_id', $user->id)
            ->where('id', $orderId)
            ->with('items.product.category')
            ->firstOrFail();
    }
}