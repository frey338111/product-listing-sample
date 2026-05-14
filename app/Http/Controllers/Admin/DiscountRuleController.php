<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HmhCategory;
use App\Models\HmhCustomerGroup;
use App\Models\HmhDiscountRule;
use App\Models\HmhDiscountRuleLink;
use App\Services\DiscountPriceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DiscountRuleController extends Controller
{
    public function __construct(private readonly DiscountPriceService $discountPriceService)
    {
    }

    public function index(): View
    {
        $discountRules = HmhDiscountRule::query()
            ->with('links')
            ->orderBy('rule_id')
            ->paginate(20);
        $categories = HmhCategory::query()
            ->orderBy('title')
            ->get(['category_id', 'title']);
        $customerGroups = HmhCustomerGroup::query()
            ->orderBy('group_title')
            ->get(['group_id', 'group_title']);

        return view('admin.discount-rules.index', compact('discountRules', 'categories', 'customerGroups'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validatedData($request);

        $discountRule = DB::transaction(function () use ($data) {
            $discountRule = HmhDiscountRule::query()->create($this->ruleAttributes($data));
            $this->syncLinks($discountRule, $data['links']);

            return $discountRule->load('links');
        });
        $this->discountPriceService->clearDiscountRateCache();

        return response()->json([
            'discountRule' => $this->discountRuleData($discountRule),
            'message' => 'Discount rule created.',
        ], 201);
    }

    public function update(Request $request, HmhDiscountRule $discountRule): JsonResponse
    {
        $data = $this->validatedData($request);

        DB::transaction(function () use ($discountRule, $data) {
            $discountRule->update($this->ruleAttributes($data));
            $this->syncLinks($discountRule, $data['links']);
        });
        $this->discountPriceService->clearDiscountRateCache();

        return response()->json([
            'discountRule' => $this->discountRuleData($discountRule->load('links')),
            'message' => 'Discount rule updated.',
        ]);
    }

    public function destroy(HmhDiscountRule $discountRule): JsonResponse
    {
        $discountRule->delete();
        $this->discountPriceService->clearDiscountRateCache();

        return response()->json([
            'message' => 'Discount rule deleted.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        $ruleType = $request->input('rule_type');
        $linkExistsRule = $ruleType === 'customer_group'
            ? Rule::exists('hmh_customer_group', 'group_id')
            : Rule::exists('hmh_category', 'category_id');

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'rule_type' => ['required', 'string', Rule::in(['category', 'customer_group'])],
            'discount' => ['required', 'integer', 'min:0', 'max:99'],
            'enabled' => ['required', 'boolean'],
            'links' => ['required', 'array', 'min:1'],
            'links.*' => ['integer', 'distinct', $linkExistsRule],
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function ruleAttributes(array $data): array
    {
        return [
            'title' => $data['title'],
            'rule_type' => $data['rule_type'],
            'discount' => $data['discount'],
            'enabled' => $data['enabled'],
        ];
    }

    /**
     * @param  array<int, int>  $links
     */
    private function syncLinks(HmhDiscountRule $discountRule, array $links): void
    {
        HmhDiscountRuleLink::query()
            ->where('rule_id', $discountRule->rule_id)
            ->delete();

        HmhDiscountRuleLink::query()->insert(
            collect($links)
                ->map(fn (int $linkId) => [
                    'rule_id' => $discountRule->rule_id,
                    'link_id' => $linkId,
                ])
                ->all()
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function discountRuleData(HmhDiscountRule $discountRule): array
    {
        return [
            'rule_id' => $discountRule->rule_id,
            'title' => $discountRule->title,
            'rule_type' => $discountRule->rule_type,
            'discount' => $discountRule->discount,
            'enabled' => $discountRule->enabled,
            'links' => $discountRule->links->pluck('link_id')->all(),
        ];
    }
}
