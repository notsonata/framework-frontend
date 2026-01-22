<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class CheckoutController extends Controller
{
    protected CartService $cartService;
    protected OrderService $orderService;

    public function __construct(CartService $cartService, OrderService $orderService)
    {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
    }

    /**
     * Display the checkout page.
     */
    public function index(Request $request)
    {
        return view('pages.checkout');
    }

    /**
     * Validate card number via API endpoint.
     */
    public function validateCard(Request $request): JsonResponse
    {
        // This could be moved to a service or kept here if simple enough.
        // Keeping logic simple here for now, or could call backend if backend has specific validation logic.
        $cardNumber = $request->input('card_number', '');
        $isValid = $this->validateLuhn($cardNumber);
        $cardType = $this->getCardType($cardNumber);
        
        return response()->json([
            'valid' => $isValid,
            'card_type' => $cardType,
        ]);
    }

    /**
     * Process the checkout and create an order.
     */
    public function process(Request $request): JsonResponse
    {
        // Gather data to send to backend
        // Ideally we forward the request data.
        
        // 1. Get cart data (if we are proxying, the backend needs to know which cart items to order)
        // Since we are moving to a stateless frontend, the backend might expect the cart items in the payload
        // OR the backend maintains a session cart.
        
        // Assumption: The backend API endpoint `/checkout` accepts the checkout payload.
        // We need to inject the `user_id` from our session handling middleware if the backend requires it explicitly,
        // or rely on the token we pass.
        
        $payload = $request->all();
        
        // If logged in, ensure user_id is handled by backend auth. 
        // If we are acting as a proxy with shared session, it works.
        // If passing a token, the backend extracts user.
        
        $result = $this->orderService->createOrder($payload);
        
        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully!',
                'order' => $result['order'],
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => $result['message'],
            'errors' => $result['errors'] ?? [],
        ], 400);
    }

    /**
     * Validate card number using Luhn algorithm.
     */
    private function validateLuhn(string $cardNumber): bool
    {
        $cardNumber = preg_replace('/[\s-]/', '', $cardNumber);
        if (!ctype_digit($cardNumber)) return false;
        $length = strlen($cardNumber);
        if ($length < 13 || $length > 19) return false;
        $sum = 0;
        $alternate = false;
        for ($i = $length - 1; $i >= 0; $i--) {
            $digit = (int) $cardNumber[$i];
            if ($alternate) {
                $digit *= 2;
                if ($digit > 9) $digit -= 9;
            }
            $sum += $digit;
            $alternate = !$alternate;
        }
        return ($sum % 10) === 0;
    }

    /**
     * Determine card type from number.
     */
    private function getCardType(string $cardNumber): ?string
    {
        $cardNumber = preg_replace('/[\s-]/', '', $cardNumber);
        if (preg_match('/^4/', $cardNumber)) return 'visa';
        if (preg_match('/^5[1-5]/', $cardNumber) || preg_match('/^2[2-7]/', $cardNumber)) return 'mastercard';
        if (preg_match('/^3[47]/', $cardNumber)) return 'amex';
        if (preg_match('/^6(?:011|5)/', $cardNumber)) return 'discover';
        return null;
    }
}
