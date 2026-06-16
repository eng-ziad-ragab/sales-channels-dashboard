<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\JsonResponse;

class OrderWebhookController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        try {
            $order = $this->orderService->createOrder($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Order processed and created successfully via webhook',
                'data' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'total_amount' => $order->total_amount,
                    'status' => $order->status
                ]
            ], 201); 

        } catch (Exception $e) {
            $statusCode = $e->getCode() == 400 ? 400 : 500;
            
            return response()->json([
                'success' => false,
                'message' => $statusCode == 400 ? $e->getMessage() : 'Failed to process order due to an internal error',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], $statusCode);
        }
    }
}
