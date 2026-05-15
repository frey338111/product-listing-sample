<?php

namespace App\Services;

use App\Models\HmhProduct;
use App\Models\User;

class DiscountPriceService
{
    public function __construct(
        private readonly DiscountRuleRateLoader $discountRuleRateLoader,
        private readonly FinalDiscountRateCalculator $finalDiscountRateCalculator,
        private readonly DiscountRateCacheService $discountRateCacheService,
    ) {}

    public function calculateFinalPrice(HmhProduct $product, ?User $customer = null): float
    {
        $categoryId = (int) $product->category_id;
        $customerGroupId = (int) ($customer?->customer_group_id ?? 0);
        $discountRate = $this->discountRate($categoryId, $customerGroupId);

        return round(((100 - $discountRate) / 100) * (float) $product->price, 2);
    }

    private function discountRate(int $categoryId, int $customerGroupId): int
    {
        return $this->discountRateCacheService->remember(
            $categoryId,
            $customerGroupId,
            fn () => $this->finalDiscountRateCalculator->calculate(
                $this->discountRuleRateLoader->load($categoryId, $customerGroupId),
            ),
        );
    }
}
