<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\ApiService; // Use generic API service for proxying or create CartApiService
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    protected CartService $cartService;
    protected ApiService $apiService;
    
    public function __construct(CartService $cartService, ApiService $apiService)
    {
        $this->cartService = $cartService;
        $this->apiService = $apiService;
    }

    /**
     * Get cart data.
     */
    public function index(Request $request): JsonResponse
    {
        // Forward to backend API to get current cart state if stored on server
        // If completely localstorage based, this might return empty or be unused by current frontend logic
        // But for architecture consistency, we'll try to fetch from backend.
        
        // For now, return mock empty as frontend relies heavily on localStorage
        return response()->json([
            'items' => [] 
        ]);
    }

    /**
     * Sync cart items from frontend.
     */
    public function sync(Request $request): JsonResponse
    {
        // This endpoint logic in previous controller was:
        // 1. Get cart from DB
        // 2. Overwrite items with request data
        // 3. Return updated cart
        
        // We should forward this sync to the backend API if possible.
        // If not, just return success since frontend is master of its own cart in this hybrid mode.
        // Assuming backend has /cart/sync
        
        // TODO: Implement backend sync if needed. 
        // For strictly frontend-session carts, we just acknowledge.
        
        return response()->json([
            'success' => true, 
            'cart' => $request->input('cart', [])
        ]);
    }

    /**
     * Add item to cart.
     */
    public function add(Request $request): JsonResponse
    {
        // Logic to verify product existence via API would be good here.
        // But simply returning success allows frontend to handle its state.
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Reset guest session.
     */
    public function resetGuest(Request $request): JsonResponse
    {
        $newGuestId = $this->cartService->resetGuestSession($request);
        
        return response()->json([
            'success' => true,
            'message' => 'Guest session reset',
            'new_session_id' => $newGuestId
        ]);
    }
}
