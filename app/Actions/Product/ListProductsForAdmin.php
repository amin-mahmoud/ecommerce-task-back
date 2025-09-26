<?php

namespace App\Actions\Product;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class ListProductsForAdmin
{
    use AsAction;

    public function handle(): LengthAwarePaginator
    {
        return Product::with('category')->orderBy('id','desc')->paginate(100);
    }

    public function authorize(ActionRequest $request): bool
    {

        return $request->user()->isAdmin();
    }

    public function asController(ActionRequest $request)
    {
        $products = $this->handle();
        return ProductResource::collection($products);
    }
}
