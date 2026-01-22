<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class UserService extends ApiService
{
    /**
     * Get user profile.
     *
     * @param int $userId
     * @return array|null
     */
    public function getProfile($userId): ?array
    {
        try {
            $response = $this->client()->get("/users/profile");
            
            if ($response->successful()) {
                $data = $response->json();
                return $data['user'] ?? null;
            }
            
            Log::error('UserService: Failed to fetch profile. Status: ' . $response->status());
            return null;
        } catch (\Exception $e) {
            Log::error('Exception fetching profile: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Update user profile.
     *
     * @param int $userId
     * @param array $data
     * @return array
     */
    public function updateProfile($userId, array $data): array
    {
        try {
            $response = $this->client()->put('/users/profile', $data);
            
            if ($response->successful()) {
                return [
                    'success' => true,
                    'user' => $response->json('user'),
                    'message' => $response->json('message') ?? 'Profile updated successfully'
                ];
            }
            
            return [
                'success' => false,
                'error' => $response->json('error') ?? 'Failed to update profile',
                'errors' => $response->json('errors') ?? []
            ];
        } catch (\Exception $e) {
            Log::error('Exception updating profile: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'An error occurred while communicating with the server.',
            ];
        }
    }

    /**
     * Change user password.
     *
     * @param int $userId
     * @param array $data
     * @return array
     */
    public function changePassword($userId, array $data): array
    {
        try {
            $response = $this->client()->post('/change-password', $data);
            
            if ($response->successful()) {
                return [
                    'success' => true,
                    'message' => $response->json('message') ?? 'Password changed successfully'
                ];
            }
            
            return [
                'success' => false,
                'error' => $response->json('error') ?? 'Failed to change password',
                'errors' => $response->json('errors') ?? []
            ];
        } catch (\Exception $e) {
            Log::error('Exception changing password: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'An error occurred while communicating with the server.',
            ];
        }
    }
}
