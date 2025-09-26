<?php

namespace App\Actions\Wishlist;

use App\Models\Product;
use App\Models\Wishlist;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class RemoveFromWishlist
{
    use AsAction;

    public function handle(int $userId, int $productId): bool
    {
        return Wishlist::where('user_id', $userId)
                ->where('product_id', $productId)
                ->delete() > 0;
    }

    public function authorize(ActionRequest $request): bool
    {
        return auth()->check();
    }

    public function asController(ActionRequest $request, Product $product)
    {
        $removed = $this->handle(auth()->id(), $product->id);

        if ($removed) {
            return response()->json(['message' => 'Product removed from wishlist']);
        }

        return response()->json(['message' => 'Product not found in wishlist'], 404);
    }
}
