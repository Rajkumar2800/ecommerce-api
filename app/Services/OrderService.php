<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;


class OrderService
{
    public function __construct(
        private CartService $cartService
    ) {}

    public function placeOrder(User $user, array $paymentData = []): Order
    {
        $cart = $this->cartService->getCart($user);

        if ($cart->items->isEmpty()) {
            throw new \Exception('Cart is empty');
        }

        return DB::transaction(function () use ($user, $cart, $paymentData) {
            $totalAmount = 0;
            $orderItemsData = [];

            foreach ($cart->items as $cartItem) {
                $product = Product::where('id', $cartItem->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    throw new \Exception("Product {$cartItem->product_id} not found");
                }

                if (!$product->hasStock($cartItem->quantity)) {
                    throw new \Exception(
                        "Insufficient stock for {$product->name}. Available: {$product->stock_quantity}"
                    );
                }

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $cartItem->quantity,
                    'price_at_purchase' => $product->price,
                ];

                $totalAmount += $product->price * $cartItem->quantity;
            }

            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'payment_method' => $paymentData['payment_method'] ?? 'cash_on_delivery',
                'bank_name' => $paymentData['bank_name'] ?? null,
                'account_holder_name' => $paymentData['account_holder_name'] ?? null,
                'account_number' => $paymentData['account_number'] ?? null,
                'ifsc_code' => $paymentData['ifsc_code'] ?? null,
                'transaction_reference' => $paymentData['transaction_reference'] ?? null,
                'payment_date' => now(),
            ]);

            foreach ($orderItemsData as $itemData) {
                $order->items()->create($itemData);

                $product = Product::find($itemData['product_id']);
                $product->decreaseStock($itemData['quantity']);
            }

            $this->cartService->clearCart($user);
            
            return $order->load('items.product.category');
        });

    }

    public function getUserOrders(User $user)
    {
        return Order::where('user_id', $user->id)
            ->with('items.product.category')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getUserOrder(User $user, int $orderId): Order
    {
        return Order::where('user_id', $user->id)
            ->where('id', $orderId)
            ->with('items.product.category')
            ->firstOrFail();
    }
}