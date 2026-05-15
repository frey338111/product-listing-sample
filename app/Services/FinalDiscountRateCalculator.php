<?php

namespace App\Services;

use App\DTO\DiscountRuleData;
use Illuminate\Support\Collection;

class FinalDiscountRateCalculator
{
    /**
     * @param  Collection<int, DiscountRuleData>  $discountRules
     */
    public function calculate(Collection $discountRules): int
    {
        return (int) $discountRules->sum(fn (DiscountRuleData $rule) => $rule->discount);
    }
}
