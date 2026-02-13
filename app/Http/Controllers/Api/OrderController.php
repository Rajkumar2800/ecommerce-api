<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\PlaceOrderRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;


class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $orders = $this->orderService->getUserOrders(auth()->user());

        return OrderResource::collection($orders);
    }

    public function show(int $orderId): OrderResource
    {
        try {
            $order = $this->orderService->getUserOrder(auth()->user(), $orderId);

            return new OrderResource($order);
        } catch (\Exception $e) {
            abort(404, 'Order not found');
        }
    }

    public function store(PlaceOrderRequest $request): JsonResponse
    {
        try {
            $paymentData = $request->only([
                'payment_method',
                'bank_name',
                'account_holder_name',
                'account_number',
                'ifsc_code',
                'transaction_reference',
            ]);

            $order = $this->orderService->placeOrder(auth()->user(), $paymentData);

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