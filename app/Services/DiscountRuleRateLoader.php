<?php

namespace App\Services;

use App\DTO\DiscountRuleData;
use App\Models\HmhDiscountRule;
use Illuminate\Support\Collection;

class DiscountRuleRateLoader
{
    /**
     * @return Collection<int, DiscountRuleData>
     */
    public function load(int $categoryId, int $customerGroupId): Collection
    {
        return $this->discountRules('category', $categoryId)
            ->merge($this->discountRules('customer_group', $customerGroupId))
            ->map(fn (HmhDiscountRule $rule) => new DiscountRuleData(
                ruleId: (int) $rule->rule_id,
                ruleType: (string) $rule->rule_type,
                discount: (int) $rule->discount,
            ))
            ->values();
    }

    /**
     * @return Collection<int, HmhDiscountRule>
     */
    private function discountRules(string $ruleType, int $linkId): Collection
    {
        if ($ruleType === 'customer_group' && $linkId === 0) {
            return collect();
        }

        return HmhDiscountRule::query()
            ->where('rule_type', $ruleType)
            ->where('enabled', true)
            ->whereHas('links', fn ($query) => $query->where('link_id', $linkId))
            ->get(['rule_id', 'rule_type', 'discount']);
    }
}
