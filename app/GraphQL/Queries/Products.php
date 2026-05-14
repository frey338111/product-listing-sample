<?php

namespace App\GraphQL\Queries;

use App\Models\HmhProduct;
use App\Models\User;
use App\Services\DiscountPriceService;
use Illuminate\Pagination\LengthAwarePaginator;
use Nuwave\Lighthouse\Execution\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class Products
{
    public function __construct(private readonly DiscountPriceService $discountPriceService)
    {
    }

    /**
     * @return LengthAwarePaginator<int, HmhProduct>
     */
    public function __invoke(mixed $root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): LengthAwarePaginator
    {
        $filterCategoryIds = $args['categoryIds'] ?? [];
        $customer = $context->user();

        $products = HmhProduct::query()
            ->with('category')
            ->when($filterCategoryIds !== [], fn ($query) => $query->whereIn('category_id', $filterCategoryIds))
            ->orderBy('product_id')
            ->paginate(
                perPage: $args['first'] ?? 9,
                page: $args['page'] ?? 1,
            );

        $products->getCollection()->each(function (HmhProduct $product) use ($customer) {
            $product->setAttribute(
                'final_price',
                $this->discountPriceService->calculateFinalPrice(
                    $product,
                    $customer instanceof User ? $customer : null,
                ),
            );
        });

        return $products;
    }
}
