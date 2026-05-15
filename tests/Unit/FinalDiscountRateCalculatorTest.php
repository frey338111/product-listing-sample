<?php

namespace Tests\Unit;

use App\DTO\DiscountRuleData;
use App\Services\FinalDiscountRateCalculator;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class FinalDiscountRateCalculatorTest extends TestCase
{
    public function test_it_calculates_total_discount_from_discount_rule_data(): void
    {
        $calculator = new FinalDiscountRateCalculator;

        $discountRate = $calculator->calculate(new Collection([
            new DiscountRuleData(ruleId: 1, ruleType: 'category', discount: 10),
            new DiscountRuleData(ruleId: 2, ruleType: 'customer_group', discount: 15),
        ]));

        $this->assertSame(25, $discountRate);
    }

    public function test_it_returns_zero_when_there_are_no_discount_rules(): void
    {
        $calculator = new FinalDiscountRateCalculator;

        $this->assertSame(0, $calculator->calculate(new Collection));
    }
}
