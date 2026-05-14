<?php

namespace App\Services;

use App\Models\HmhDiscountRule;
use App\Models\HmhProduct;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DiscountPriceService
{
    private const CACHE_INDEX_KEY = 'discount_rate_cache_keys';

    public function calculateFinalPrice(HmhProduct $product, ?User $customer = null): float
    {
        $categoryId = (int) $product->category_id;
        $customerGroupId = (int) ($customer?->customer_group_id ?? 0);
        $discountRate = $this->discountRate($categoryId, $customerGroupId);

        return round(((100 - $discountRate) / 100) * (float) $product->price, 2);
    }

    public function clearDiscountRateCache(): void
    {
        $cacheKeys = Cache::get(self::CACHE_INDEX_KEY, []);

        foreach ($cacheKeys as $cacheKey) {
            Cache::forget($cacheKey);
        }

        Cache::forget(self::CACHE_INDEX_KEY);
    }

    private function discountRate(int $categoryId, int $customerGroupId): int
    {
        $cacheKey = $this->cacheKey($categoryId, $customerGroupId);
        $this->trackCacheKey($cacheKey);

        return Cache::rememberForever(
            $cacheKey,
            fn () => $this->categoryDiscountRate($categoryId) + $this->customerGroupDiscountRate($customerGroupId),
        );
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

    private function cacheKey(int $categoryId, int $customerGroupId): string
    {
        return "{$categoryId}_{$customerGroupId}_discount_rate";
    }

    private function categoryDiscountRate(int $categoryId): int
    {
        return (int) HmhDiscountRule::query()
            ->where('rule_type', 'category')
            ->where('enabled', true)
            ->whereHas('links', fn ($query) => $query->where('link_id', $categoryId))
            ->sum('discount');
    }

    private function customerGroupDiscountRate(int $customerGroupId): int
    {
        if ($customerGroupId === 0) {
            return 0;
        }

        return (int) HmhDiscountRule::query()
            ->where('rule_type', 'customer_group')
            ->where('enabled', true)
            ->whereHas('links', fn ($query) => $query->where('link_id', $customerGroupId))
            ->sum('discount');
    }
}
