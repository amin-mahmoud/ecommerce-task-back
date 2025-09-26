<?php

namespace App\Actions\Product;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowProduct
{
    use AsAction;

    public function handle(Product $product): Product
    {
        return $product->load('category');
    }

    public function asController(Product $product)
    {
        $product = $this->handle($product);
        return new ProductResource($product);
    }
}
