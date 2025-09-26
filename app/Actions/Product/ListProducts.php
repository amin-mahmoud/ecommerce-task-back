<?php

namespace App\Actions\Product;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Lorisleiva\Actions\Concerns\AsAction;

class ListProducts
{
    use AsAction;

    public function handle(array $filters = []): \Illuminate\Pagination\LengthAwarePaginator
    {
        $query = Product::with('category');

        // Filter by category (including nested children)
        if (isset($filters['category_id'])) {
            $categoryIds = $this->getCategoryWithChildren($filters['category_id']);
            $query->whereIn('category_id', $categoryIds);
        }

        // Price range filters
        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        // Search by name
        if (isset($filters['search'])) {
            $query->where('name', 'LIKE', '%' . $filters['search'] . '%');
        }

        return $query->paginate(12);
    }

    public function asController(Request $request)
    {
        $filters = $request->only(['category_id', 'min_price', 'max_price', 'search']);
        $products = $this->handle($filters);

        return ProductResource::collection($products);
    }

    private function getCategoryWithChildren($categoryId): array
    {
        $category = \App\Models\Category::find($categoryId);
        if (!$category) return [$categoryId];

        $categoryIds = [$categoryId];
        $children = $category->children()->pluck('id')->toArray();

        foreach ($children as $childId) {
            $categoryIds = array_merge($categoryIds, $this->getCategoryWithChildren($childId));
        }

        return array_unique($categoryIds);
    }
}
