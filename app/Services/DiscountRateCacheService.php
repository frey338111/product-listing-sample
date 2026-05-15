<?php

namespace App\Services;

use Closure;
use Illuminate\Support\Facades\Cache;

class DiscountRateCacheService
{
    private const CACHE_INDEX_KEY = 'discount_rate_cache_keys';

    public function remember(int $categoryId, int $customerGroupId, Closure $callback): int
    {
        $cacheKey = $this->cacheKey([
            'category_id' => $categoryId,
            'customergroup_id' => $customerGroupId,
        ]);
        $this->trackCacheKey($cacheKey);

        return (int) Cache::rememberForever($cacheKey, $callback);
    }

    public function clear(): void
    {
        $cacheKeys = Cache::get(self::CACHE_INDEX_KEY, []);

        foreach ($cacheKeys as $cacheKey) {
            Cache::forget($cacheKey);
        }

        Cache::forget(self::CACHE_INDEX_KEY);
    }

    private function trackCacheKey(string $cacheKey): void
    {
        $cacheKeys = Cache::get(self::CACHE_INDEX_KEY, []);

        if (in_array($cacheKey, $cacheKeys, true)) {
            return;
        }

        $cacheKeys[] = $cacheKey;
        Cache::forever(self::CACHE_INDEX_KEY, $cacheKeys);
    }

    /**
     * @param  array<string, mixed>  $keyParts
     */
    private function cacheKey(array $keyParts): string
    {
        ksort($keyParts);

        return md5(serialize($keyParts).self::CACHE_INDEX_KEY);
    }
}
