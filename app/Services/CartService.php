<?php

namespace App\Services;

// use App\Models\Cart; // Removed - frontend doesn't have direct DB access
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

/**
 * CartService - Single responsibility for cart identification and resolution.
 * 
 * NOTE: In separated architecture, frontend should call backend API for cart operations.
 * This service is temporarily modified to work without direct database access.
 */
class CartService
{
    /**
     * Ensure guest session cookie exists, return the session ID.
     */
    public function ensureGuestIdCookie(Request $request): string
    {
        $guestId = $request->cookie('eshop_session_id');
        
        if (!$guestId) {
            $guestId = Str::uuid()->toString();
            Cookie::queue('eshop_session_id', $guestId, 60 * 24 * 30, null, null, null, false); // 30 days, not HttpOnly
        }
        
        return $guestId;
    }
    
    /**
     * Get the active cart for the current request.
     * 
     * TODO: This should call the backend API instead of direct database access.
     * For now, returns a mock cart object.
     */
    public function getActiveCart(Request $request)
    {
        // Temporary: Return mock cart object instead of querying database
        return (object)[
            'id' => null,
            'user_id' => $request->attributes->get('auth_user_id'),
            'session_id' => $this->ensureGuestIdCookie($request),
            'items' => [],
            'created_at' => now(),
            'updated_at' => now(),
        ];
        
        // Original code commented out - requires Cart model which doesn't exist in frontend
        /*
        $userId = $request->attributes->get('auth_user_id');
        
        if ($userId) {
            // Authenticated user - get or create user cart
            return Cart::firstOrCreate(['user_id' => $userId]);
        }
        
        // Guest - get or create cart by session cookie
        $guestId = $this->ensureGuestIdCookie($request);
        return Cart::firstOrCreate(['session_id' => $guestId]);
        */
    }
    
    /**
     * Rotate guest session cookie and optionally delete old guest cart.
     * Called on logout to ensure fresh guest cart.
     */
    public function resetGuestSession(Request $request): string
    {
        $oldGuestId = $request->cookie('eshop_session_id');
        
        // Original code commented out - requires Cart model
        /*
        // Delete old guest cart if it exists
        if ($oldGuestId) {
            Cart::where('session_id', $oldGuestId)->delete();
        }
        */
        
        // Generate new session ID and queue cookie
        $newGuestId = Str::uuid()->toString();
        Cookie::queue('eshop_session_id', $newGuestId, 60 * 24 * 30, null, null, null, false); // 30 days, not HttpOnly
        
        return $newGuestId;
    }
}
