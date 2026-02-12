<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\PlaceOrderRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * OrderController handles order operations.
 * 
 * Why use OrderService?
 * - Order placement is a complex multi-step transaction
 * - Requires coordination between Order, OrderItem, Product, Cart
 * - Critical business logic: stock management, atomicity
 * - Database transactions ensure data integrity
 */
class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService
    ) {}

    /**
     * Get user's order history.
     *
     * @return AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
        $orders = $this->orderService->getUserOrders(auth()->user());

        return OrderResource::collection($orders);
    }

    /**
     * Get a specific order.
     *
     * @param int $orderId
     * @return OrderResource
     */
    public function show(int $orderId): OrderResource
    {
        try {
            $order = $this->orderService->getUserOrder(auth()->user(), $orderId);

            return new OrderResource($order);
        } catch (\Exception $e) {
            abort(404, 'Order not found');
        }
    }

    /**
     * Place a new order from cart.
     * 
     * This demonstrates proper transaction handling:
     * - All operations succeed or all fail (atomicity)
     * - Stock is locked during order placement (prevents race conditions)
     * - Cart is cleared only after successful order
     *
     * @param PlaceOrderRequest $request
     * @return JsonResponse
     */
    public function store(PlaceOrderRequest $request): JsonResponse
    {
        try {
            $order = $this->orderService->placeOrder(auth()->user());

            return response()->json([
                'message' => 'Order placed successfully',
                'order' => new OrderResource($order),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}