<?php

namespace App\Actions\Cart;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowCart
{
    use AsAction;

    public function handle(int $userId): Order
    {
        return $this->getOrCreateCart($userId);
    }

    public function asController()
    {
        $cart = $this->handle(auth()->id());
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
}
