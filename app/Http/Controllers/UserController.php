<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Get the user's profile data.
     */
    public function getProfile(Request $request): JsonResponse
    {
        $userId = $request->attributes->get('auth_user_id');

        if (!$userId) {
            return response()->json([
                'success' => false,
                'error' => 'Please log in to view your profile',
            ], 401);
        }

        $profile = $this->userService->getProfile($userId);

        if (!$profile) {
            return response()->json([
                'success' => false,
                'error' => 'Profile not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'user' => $profile,
        ]);
    }

    /**
     * Update the user's profile data.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $userId = $request->attributes->get('auth_user_id');

        if (!$userId) {
            return response()->json([
                'success' => false,
                'error' => 'Please log in to update your profile',
            ], 401);
        }

        $data = $request->only([
            'first_name',
            'middle_name',
            'last_name',
            'country_code',
            'phone',
            'address1',
            'address2',
        ]);

        $result = $this->userService->updateProfile($userId, $data);

        return response()->json($result);
    }

    /**
     * Change the user's password.
     */
    public function changePassword(Request $request): JsonResponse
    {
        $userId = $request->attributes->get('auth_user_id');

        if (!$userId) {
            return response()->json([
                'success' => false,
                'error' => 'Please log in to change your password',
            ], 401);
        }

        $data = $request->only([
            'current_password',
            'new_password',
            'confirm_password',
        ]);

        $result = $this->userService->changePassword($userId, $data);

        return response()->json($result);
    }
}
