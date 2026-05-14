<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HmhCategory;
use App\Models\HmhProduct;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $categories = HmhCategory::query()
            ->orderBy('title')
            ->get();

        $products = HmhProduct::query()
            ->with('category')
            ->orderBy('product_id')
            ->paginate(20);

        return view('admin.products.index', compact('categories', 'products'));
    }

    public function store(Request $request): JsonResponse
    {
        $product = HmhProduct::query()->create($this->validatedData($request));
        $product->load('category');

        return response()->json([
            'message' => 'Product created.',
            'product' => $this->productData($product),
        ], 201);
    }

    public function update(Request $request, HmhProduct $product): JsonResponse
    {
        $product->update($this->validatedData($request));
        $product->load('category');

        return response()->json([
            'message' => 'Product updated.',
            'product' => $this->productData($product),
        ]);
    }

    public function destroy(HmhProduct $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'message' => 'Product deleted.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:hmh_category,category_id'],
            'price' => ['nullable', 'numeric', 'min:0'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function productData(HmhProduct $product): array
    {
        return [
            'product_id' => $product->product_id,
            'title' => $product->title,
            'description' => $product->description,
            'category_id' => $product->category_id,
            'category_title' => $product->category?->title ?? 'Uncategorized',
            'price' => $product->price,
            'price_formatted' => '£'.number_format((float) $product->price, 2),
        ];
    }
}
