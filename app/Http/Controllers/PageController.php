<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\View\View;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PageController extends Controller
{
    protected ApiService $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * Get settings from backend API.
     */
    private function getSettings(): array
    {
        try {
            // Use ApiService client to reuse configuration (base URL, headers)
            // Reflection or public getter needed if we want to use the protected client(), 
            // OR we just use the facade with the config we know.
            // Let's implement a clean get method in ApiService or just use Http::baseUrl here.
            
            $url = config('services.backend.url') ?? env('BACKEND_API_URL');
            $response = Http::get($url . '/admin/settings');
            
            if ($response->successful()) {
                $data = $response->json();
                
                if (is_array($data)) {
                    if (isset($data[0]) && is_array($data[0]) && isset($data[0]['key'])) {
                        $settings = [];
                        foreach ($data as $setting) {
                            if (isset($setting['key']) && isset($setting['value'])) {
                                $settings[$setting['key']] = $setting['value'];
                            }
                        }
                        return $settings;
                    }
                    return $data;
                }
            }
        } catch (\Exception $e) {
            Log::error('Failed to fetch settings from backend: ' . $e->getMessage());
        }
        
        return [
            'sold_out_image_home' => 'https://images.unsplash.com/photo-1643387848945-da63360662f4?w=800&q=80',
            'sold_out_title' => 'Sold Out',
            'sold_out_subtitle' => 'Last Drop',
        ];
    }

    public function home(): View
    {
        $settings = $this->getSettings();
        return view('pages.home', compact('settings'));
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
    
    public function cart(): View
    {
        return view('pages.cart');
    }

    public function privacyPolicy(): View
    {
        return view('privacy-policy');
    }

    public function termsOfService(): View
    {
        return view('terms-of-service');
    }

    public function shippingPolicy(): View
    {
        return view('shipping-policy');
    }

    public function account(): View
    {
        return view('pages.account');
    }
}
