<?php

namespace App\Actions\Order;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowOrder
{
    use AsAction;

    public function handle(Order $order): Order
    {
        return $order->load('items.product.category');
    }

    public function authorize(ActionRequest $request): bool
    {
        $order = $request->order;
        return $order->user_id == auth()->id();
    }

    public function asController(ActionRequest $request, Order $order)
    {
        $order = $this->handle($order);
        return new OrderResource($order);
    }
}
