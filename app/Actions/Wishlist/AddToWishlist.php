<?php

namespace App\Actions\Wishlist;

use App\Models\Wishlist;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class AddToWishlist
{
    use AsAction;

    public function handle(int $userId, int $productId): Wishlist
    {
        return Wishlist::firstOrCreate([
            'user_id' => $userId,
            'product_id' => $productId,
        ]);
    }

    public function authorize(ActionRequest $request): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
        ];
    }

    public function asController(ActionRequest $request)
    {
        $wishlistItem = $this->handle(
            auth()->id(),
            $request->validated('product_id')
        );

        return response()->json([
            'message' => 'Product added to wishlist',
            'wishlist_item' => $wishlistItem
        ]);
    }
}
