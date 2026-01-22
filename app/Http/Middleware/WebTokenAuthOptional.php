<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Optional Bearer token authentication for web routes.
 * 
 * - If no token: continue as guest (cart works via cookie)
 * - If valid token: set auth_user_id on request attributes
 * - If invalid/expired token: return 401 (so frontend can clear stale token)
 */
class WebTokenAuthOptional
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        
        // No token = guest mode, continue normally
        if (!$token) {
            return $next($request);
        }
        
        // Use Backend API to validate token
        $baseUrl = config('services.backend.url') ?? env('BACKEND_API_URL');
        
        if (!$baseUrl) {
            Log::error('WebTokenAuthOptional: BACKEND_API_URL not configured');
            return response()->json([
                'success' => false,
                'message' => 'Backend API URL not configured.',
            ], 500);
        }
        
        try {
            $response = Http::withToken($token)->get($baseUrl . '/users/profile');
            
            if ($response->successful()) {
                $userData = $response->json('user');
                if ($userData && isset($userData['id'])) {
                    // Valid token - attach user ID
                    $request->attributes->set('auth_user_id', $userData['id']);
                }
            } elseif ($response->status() === 401) {
                // Token is invalid or expired
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or expired token.',
                ], 401);
            }
            // If other error (500), mostly ignore and treat as guest or log warning?
            // Safer to just ignore for optional auth if backend is down, but 401 is important to signal frontend logout.
            
        } catch (\Exception $e) {
            // Fail silently or log error? For optional auth, maybe silent fail is safer 
            // but if we need auth for Orders page, it might be better to return error?
            // But this middleware is "Optional".
            // Let's log it.
            Log::warning('WebTokenAuthOptional: Failed to validate token via API: ' . $e->getMessage());
        }
        
        return $next($request);
    }
}
