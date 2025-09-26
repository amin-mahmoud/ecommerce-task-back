<?php

namespace App\Actions\Wishlist;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowWishlist
{
    use AsAction;

    public function handle(int $userId): \Illuminate\Database\Eloquent\Collection
    {
        return Product::whereHas('wishlists', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with('category')->get();
    }

    public function asController()
    {
        $products = $this->handle(auth()->id());
        return ProductResource::collection($products);
    }
}
