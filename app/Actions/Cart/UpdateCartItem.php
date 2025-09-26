<?php

namespace App\Actions\Cart;

use App\Http\Resources\OrderResource;
use App\Models\OrderItem;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateCartItem
{
    use AsAction;

    public function handle(OrderItem $orderItem, int $quantity): OrderItem
    {
        $orderItem->update(['quantity' => $quantity]);
        $this->updateCartTotal($orderItem->order);

        return $orderItem;
    }

    public function authorize(ActionRequest $request, OrderItem $orderItem): bool
    {
        return $request->orderItem->order->user_id === auth()->id()
            && $request->orderItem->order->status === 'cart';
    }

    public function rules(): array
    {
        return [
            'quantity' => 'required|integer|min:1',
        ];
    }

    public function asController(ActionRequest $request, OrderItem $orderItem)
    {
        $this->handle($orderItem, $request->validated('quantity'));

        return new OrderResource($orderItem->order->load('items.product'));
    }

    private function updateCartTotal($cart): void
    {
        $total = $cart->items->sum(function ($item) {
            return $item->quantity * $item->price;
        });

        $cart->update(['total_price' => $total]);
    }
}
