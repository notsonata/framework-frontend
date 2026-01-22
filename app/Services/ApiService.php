<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ApiService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.backend.url') ?? env('BACKEND_API_URL');
        
        if (empty($this->baseUrl)) {
            Log::warning('BACKEND_API_URL is not set in environment variables.');
        }
    }

    /**
     * Get the configured HTTP client with default headers.
     *
     * @return \Illuminate\Http\Client\PendingRequest
     */
    protected function client()
    {
        $client = Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->withHeaders([
                'X-Requested-With' => 'XMLHttpRequest',
            ]);
            
        // Forward Bearer token from current request if available
        $token = request()->bearerToken();
        if ($token) {
            Log::info('ApiService: Forwarding token: ' . substr($token, 0, 10) . '...');
            $client->withToken($token);
        } else {
            Log::warning('ApiService: No token found in request to forward.');
        }
        
        return $client;
    }
}
