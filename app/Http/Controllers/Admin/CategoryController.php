<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HmhCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = HmhCategory::query()
            ->orderBy('category_id')
            ->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): JsonResponse
    {
        $category = HmhCategory::query()->create($this->validatedData($request));

        return response()->json([
            'category' => $this->categoryData($category),
            'message' => 'Category created.',
        ], 201);
    }

    public function update(Request $request, HmhCategory $category): JsonResponse
    {
        $category->update($this->validatedData($request));

        return response()->json([
            'category' => $this->categoryData($category),
            'message' => 'Category updated.',
        ]);
    }

    public function destroy(HmhCategory $category): JsonResponse
    {
        if ($category->products()->exists()) {
            return response()->json([
                'message' => 'This category has products and cannot be deleted.',
            ], 422);
        }

        $category->delete();

        return response()->json([
            'message' => 'Category deleted.',
        ]);
    }

    /**
     * @return array<string, string|null>
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);
    }

    /**
     * @return array<string, int|string|null>
     */
    private function categoryData(HmhCategory $category): array
    {
        return [
            'category_id' => $category->category_id,
            'title' => $category->title,
            'description' => $category->description,
        ];
    }
}
