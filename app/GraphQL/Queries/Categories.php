<?php

namespace App\GraphQL\Queries;

use App\Models\HmhCategory;
use Illuminate\Database\Eloquent\Collection;
use Nuwave\Lighthouse\Execution\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class Categories
{
    /**
     * @return Collection<int, HmhCategory>
     */
    public function __invoke(mixed $root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): Collection
    {
        return HmhCategory::query()
            ->orderBy('category_id')
            ->get();
    }
}
