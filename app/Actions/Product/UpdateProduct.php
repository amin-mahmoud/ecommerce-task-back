<?php

namespace App\Actions\Product;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateProduct
{
    use AsAction;

    public function handle(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->fresh()->load('category');
    }

    public function authorize(ActionRequest $request): bool
    {
        return $request->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'image_url' => 'nullable|url',
            'inventory_count' => 'sometimes|integer|min:0',
            'category_id' => 'sometimes|exists:categories,id',
        ];
    }

    public function asController(ActionRequest $request, Product $product)
    {
        $product = $this->handle($product, $request->validated());
        return new ProductResource($product);
    }
}
