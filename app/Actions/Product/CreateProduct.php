<?php

namespace App\Actions\Product;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateProduct
{
    use AsAction;

    public function handle(array $data): Product
    {
        return Product::create($data);
    }

    public function authorize(ActionRequest $request): bool
    {
        return $request->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image_url' => 'nullable|url',
            'inventory_count' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ];
    }

    public function asController(ActionRequest $request)
    {
        $product = $this->handle($request->validated());
        return new ProductResource($product->load('category'));
    }
}
