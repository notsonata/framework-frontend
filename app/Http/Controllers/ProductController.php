<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ProductController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    private function getSettings(): array
    {
        try {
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

    /**
     * Products listing page.
     */
    public function index(): View
    {
        $settings = $this->getSettings();
        return view('pages.products', compact('settings'));
    }

    /**
     * Product detail page.
     */
    public function show(string $id, ?string $slug = null): View
    {
        $productData = $this->productService->getProduct($id);

        if (!$productData) {
            abort(404, 'Product not found');
        }

        // Convert array to object for Blade compatibility
        $product = (object) $productData;

        // Suggested products: Fetch from API or mock via service
        $suggested = $this->productService->getRelatedProducts($id, 4)
            ->map(fn($item) => (object) $item);

        // Frequently bought together: Mock via service
        $frequentlyBought = $this->productService->getRelatedProducts($id, 4)
            ->map(fn($item) => (object) $item);

        return view('pages.product_detail', compact('product', 'suggested', 'frequentlyBought'));
    }
}

