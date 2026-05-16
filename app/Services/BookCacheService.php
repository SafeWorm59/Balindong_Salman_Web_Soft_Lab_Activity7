<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Request;

class BookCacheService
{
    /**
     * Cache key prefix for catalog listings.
     */
    const CATALOG_PREFIX = 'books:catalog';

    /**
     * Cache key prefix for ISBN lookups.
     */
    const ISBN_PREFIX = 'books:isbn';

    /**
     * Cache TTL in seconds (2 hours).
     */
    const TTL = 7200;

    /**
     * Get cached catalog listing or fetch and cache it.
     *
     * @param int $page
     * @param int $perPage
     * @param array $filters
     * @return mixed
     */
    public function getCatalog(int $page = 1, int $perPage = 100, array $filters = [])
    {
        // Create a unique cache key based on filters and pagination
        $key = self::CATALOG_PREFIX . ':' . md5(json_encode([
            'page' => $page,
            'perPage' => $perPage,
            'filters' => $filters,
        ]));

        // Try to get from cache
        if (Cache::has($key)) {
            return Cache::get($key);
        }

        // If not in cache, we would normally fetch from repository and then cache.
        // However, to avoid coupling, we return null and let the controller handle the fetch.
        // Alternatively, we can accept a callback to fetch the data.
        // For simplicity, we'll return null and expect the caller to set the cache.
        return null;
    }

    /**
     * Set catalog listing in cache with tagging.
     *
     * @param int $page
     * @param int $perPage
     * @param array $filters
     * @param mixed $data
     * @return void
     */
    public function setCatalog(int $page, int $perPage, array $filters, $data): void
    {
        $key = self::CATALOG_PREFIX . ':' . md5(json_encode([
            'page' => $page,
            'perPage' => $perPage,
            'filters' => $filters,
        ]));

        // Tag by category if present in filters
        $tags = [];
        if (!empty($filters['category_id'])) {
            $tags[] = 'category:' . $filters['category_id'];
        }
        // Also add a general catalog tag for bulk invalidation if needed
        $tags[] = 'catalog';

        Cache::tags($tags)->put($key, $data, self::TTL);
    }

    /**
     * Get cached book by ISBN.
     *
     * @param string $isbn
     * @return mixed|null
     */
    public function getByIsbn(string $isbn)
    {
        $key = self::ISBN_PREFIX . ':' . $isbn;
        return Cache::has($key) ? Cache::get($key) : null;
    }

    /**
     * Cache book by ISBN.
     *
     * @param string $isbn
     * @param mixed $data
     * @return void
     */
    public function setByIsbn(string $isbn, $data): void
    {
        $key = self::ISBN_PREFIX . ':' . $isbn;
        Cache::put($key, $data, self::TTL);
    }

    /**
     * Invalidate catalog cache for a specific category.
     *
     * @param int $categoryId
     * @return void
     */
    public function invalidateCategory(int $categoryId): void
    {
        Cache::tags(['category:' . $categoryId])->flush();
    }

    /**
     * Invalidate the entire catalog cache (use with caution).
     *
     * @return void
     */
    public function invalidateCatalog(): void
    {
        Cache::tags(['catalog'])->flush();
    }

    /**
     * Invalidate ISBN cache.
     *
     * @param string $isbn
     * @return void
     */
    public function invalidateIsbn(string $isbn): void
    {
        Cache::forget(self::ISBN_PREFIX . ':' . $isbn);
    }
}