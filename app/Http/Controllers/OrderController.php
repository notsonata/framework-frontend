<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Display the user's orders page.
     */
    public function index(Request $request): View
    {
        return view('pages.orders');
    }

    /**
     * Get the user's orders as JSON.
     */
    public function getOrders(Request $request): JsonResponse
    {
        $userId = $request->attributes->get('auth_user_id');

        \Log::info('OrderController::getOrders - Called', [
            'auth_user_id' => $userId,
            'has_bearer_token' => $request->bearerToken() !== null,
            'bearer_token_prefix' => $request->bearerToken() ? substr($request->bearerToken(), 0, 10) : null
        ]);

        if (!$userId) {
            \Log::warning('OrderController::getOrders - No auth_user_id found');
            return response()->json([
                'success' => false,
                'message' => 'Please log in to view your orders',
                'orders' => [],
            ], 401);
        }

        $orders = $this->orderService->getOrders($userId);

        \Log::info('OrderController::getOrders - Returning orders', ['count' => $orders->count()]);

        return response()->json([
            'success' => true,
            'orders' => $orders,
        ]);
    }
}
