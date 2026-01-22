<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class OrderService extends ApiService
{
    /**
     * Get orders for the current user.
     *
     * @param string|int $userId
     * @return \Illuminate\Support\Collection
     */
    public function getOrders($userId): Collection
    {
        try {
            // Note: In a real API gateway scenario, we would pass the user's token.
            // Here we assume the backend validates the request based on the session/token we forward
            // or we make a server-to-server call if we are acting as a BFF (Backend for Frontend).
            // For this implementation, we'll try to fetch orders for the user from the backend.
            
            Log::info('OrderService: Fetching orders for user', ['user_id' => $userId]);
            
            $response = $this->client()->get("/users/{$userId}/orders");
            
            Log::info('OrderService: Response received', [
                'status' => $response->status(),
                'successful' => $response->successful(),
                'body_preview' => substr($response->body(), 0, 200)
            ]);
            
            if ($response->successful()) {
                $orders = collect($response->json('orders') ?? []);
                Log::info('OrderService: Orders fetched successfully', ['count' => $orders->count()]);
                return $orders;
            }
            
            Log::error('OrderService: Failed to fetch orders. Status: ' . $response->status() . ' URL: ' . "/users/{$userId}/orders" . ' Body: ' . $response->body());
            return collect([]);
        } catch (\Exception $e) {
            Log::error('Exception fetching orders: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Create a new order.
     *
     * @param array $data
     * @return array
     */
    public function createOrder(array $data): array
    {
        try {
            $response = $this->client()->post('/checkout/process', $data);
            
            if ($response->successful()) {
                return [
                    'success' => true,
                    'order' => $response->json('order'),
                    'message' => $response->json('message')
                ];
            }
            
            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Failed to create order',
                'errors' => $response->json('errors') ?? []
            ];
        } catch (\Exception $e) {
            Log::error('Exception creating order: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while communicating with the server.',
                'error' => $e->getMessage()
            ];
        }
    }
}
