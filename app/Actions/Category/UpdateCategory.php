<?php

namespace App\Actions\Category;

use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Support\Str;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateCategory
{
    use AsAction;

    public function handle(Category $category, array $data): Category
    {
        if (isset($data['name']) && !isset($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $category->update($data);
        return $category->fresh();
    }

    public function authorize(ActionRequest $request): bool
    {
        return $request->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'slug' => 'sometimes|string|max:255|unique:categories,slug,' . request()->route('category')->id,
            'parent_id' => 'nullable|exists:categories,id',
        ];
    }

    public function asController(ActionRequest $request, Category $category)
    {
        $category = $this->handle($category, $request->validated());
        return new CategoryResource($category);
    }
}
