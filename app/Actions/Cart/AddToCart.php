<?php

namespace App\Actions\Cart;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class AddToCart
{
    use AsAction;

    public function handle(int $userId, int $productId, int $quantity): Order
    {
        $cart = $this->getOrCreateCart($userId);
        $product = Product::findOrFail($productId);

        // Check if product already exists in cart
        $existingItem = $cart->items()->where('product_id', $product->id)->first();

        if ($existingItem) {
            $existingItem->update([
                'quantity' => $existingItem->quantity + $quantity
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price,
            ]);
        }

        $this->updateCartTotal($cart);
        return $cart;
    }

    public function authorize(ActionRequest $request): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ];
    }

    public function asController(ActionRequest $request)
    {
        $cart = $this->handle(
            auth()->id(),
            $request->validated('product_id'),
            $request->validated('quantity')
        );

        return new OrderResource($cart->load('items.product'));
    }

    private function getOrCreateCart(int $userId): Order
    {
        return Order::firstOrCreate([
            'user_id' => $userId,
            'status' => 'cart',
        ], [
            'total_price' => 0,
        ]);
    }

    private function updateCartTotal(Order $cart): void
    {
        $total = $cart->items->sum(function ($item) {
            return $item->quantity * $item->price;
        });

        $cart->update(['total_price' => $total]);
    }
}
