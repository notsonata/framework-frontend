<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class ProductService extends ApiService
{
    /**
     * Get a list of products.
     *
     * @param array $params
     * @return \Illuminate\Support\Collection
     */
    public function getProducts(array $params = []): Collection
    {
        try {
            $response = $this->client()->get('/products', $params);
            
            if ($response->successful()) {
                return collect($response->json('products') ?? []);
            }
            
            Log::error('Failed to fetch products from API: ' . $response->status());
            return collect([]);
        } catch (\Exception $e) {
            Log::error('Exception fetching products: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Get a single product by ID.
     *
     * @param string|int $id
     * @return array|null
     */
    public function getProduct($id): ?array
    {
        try {
            $response = $this->client()->get("/products/{$id}");
            
            if ($response->successful()) {
                return $response->json('product');
            }
            
            return null;
        } catch (\Exception $e) {
            Log::error("Exception fetching product {$id}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get related products (mock logic via API or client-side filtering if API doesn't support it directly yet).
     * Ideally, the API should provide this. For now, we fetch a few products.
     *
     * @param string|int $excludeId
     * @param int $limit
     * @return \Illuminate\Support\Collection
     */
    public function getRelatedProducts($excludeId, $limit = 4): Collection
    {
        // For now, just fetch random products as suggestions if API doesn't have a dedicated endpoint
        // You might want to implement /products/related/{id} on the backend later
        return $this->getProducts(['limit' => $limit, 'exclude' => $excludeId]);
    }
}
