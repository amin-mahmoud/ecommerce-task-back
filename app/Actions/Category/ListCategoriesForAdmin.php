<?php

namespace App\Actions\Category;

use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class ListCategoriesForAdmin
{
    use AsAction;

    public function handle(): \Illuminate\Database\Eloquent\Collection
    {
        return Category::with(['children', 'parent'])
            ->withCount('products')
            ->get();
    }

    public function authorize(ActionRequest $request): bool
    {
        return $request->user()->isAdmin();
    }

    public function asController(ActionRequest $request)
    {
        $categories = $this->handle();
        return CategoryResource::collection($categories);
    }
}
