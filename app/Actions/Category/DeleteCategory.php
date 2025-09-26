<?php

namespace App\Actions\Category;

use App\Models\Category;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class DeleteCategory
{
    use AsAction;

    public function handle(Category $category): bool
    {
        // Check if category has products
        if ($category->products()->count() > 0) {
            throw new \Exception('Cannot delete category with products');
        }

        // Check if category has children
        if ($category->children()->count() > 0) {
            throw new \Exception('Cannot delete category with subcategories');
        }

        return $category->delete();
    }

    public function authorize(ActionRequest $request): bool
    {
        return $request->user()->isAdmin();
    }

    public function asController(ActionRequest $request, Category $category)
    {
        try {
            $this->handle($category);
            return response()->json(['message' => 'Category deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
