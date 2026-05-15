<?php

namespace App\DTO;

readonly class DiscountRuleData
{
    public function __construct(
        public int $ruleId,
        public string $ruleType,
        public int $discount,
    ) {}
}
