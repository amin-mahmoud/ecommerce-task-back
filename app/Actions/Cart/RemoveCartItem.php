<?php

namespace App\Actions\Cart;

use App\Http\Resources\OrderResource;
use App\Models\OrderItem;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class RemoveCartItem
{
    use AsAction;

    public function handle(OrderItem $orderItem): bool
    {
        $cart = $orderItem->order;
        $orderItem->delete();
        $this->updateCartTotal($cart);

        return true;
    }

    public function authorize(ActionRequest $request, OrderItem $orderItem): bool
    {
        return $orderItem->order->user_id === auth()->id()
            && $orderItem->order->status === 'cart';
    }

    public function asController(ActionRequest $request, OrderItem $orderItem)
    {
        $cart = $orderItem->order;
        $this->handle($orderItem);

        return new OrderResource($cart->load('items.product'));
    }

    private function updateCartTotal($cart): void
    {
        $total = $cart->items->sum(function ($item) {
            return $item->quantity * $item->price;
        });

        $cart->update(['total_price' => $total]);
    }
}
