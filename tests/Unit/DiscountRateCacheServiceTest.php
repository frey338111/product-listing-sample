<?php

namespace Tests\Unit;

use App\Services\DiscountRateCacheService;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class DiscountRateCacheServiceTest extends TestCase
{
    public function test_it_builds_discount_rate_cache_key_from_hashed_key_parts(): void
    {
        Cache::flush();

        $service = new DiscountRateCacheService;
        $callbackRuns = 0;

        $firstResult = $service->remember(10, 20, function () use (&$callbackRuns) {
            $callbackRuns++;

            return 30;
        });
        $secondResult = $service->remember(10, 20, function () use (&$callbackRuns) {
            $callbackRuns++;

            return 40;
        });

        $expectedCacheKey = md5(serialize([
            'category_id' => 10,
            'customergroup_id' => 20,
        ]).'discount_rate_cache_keys');

        $this->assertSame(30, $firstResult);
        $this->assertSame(30, $secondResult);
        $this->assertSame(1, $callbackRuns);
        $this->assertSame([$expectedCacheKey], Cache::get('discount_rate_cache_keys'));
    }
}
