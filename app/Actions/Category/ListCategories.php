<?php

namespace App\Actions\Category;

use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Lorisleiva\Actions\Concerns\AsAction;

class ListCategories
{
    use AsAction;

    public function handle(): \Illuminate\Database\Eloquent\Collection
    {
        return Category::whereNull('parent_id')
            ->with('children')
            ->get();
    }

    public function asController()
    {
        $categories = $this->handle();
        return CategoryResource::collection($categories);
    }
}
