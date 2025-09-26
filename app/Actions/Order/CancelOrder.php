<?php

namespace App\Actions\Order;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class CancelOrder
{
    use AsAction;

    public function handle(Order $order): Order
    {
        if (!in_array($order->status, ['pending'])) {
            throw new \Exception('Order cannot be cancelled');
        }

        return DB::transaction(function () use ($order) {
            // Restore inventory
            foreach ($order->items as $item) {
                $item->product->increment('inventory_count', $item->quantity);
            }

            // Update order status
            $order->update(['status' => 'cancelled']);

            return $order;
        });
    }

    public function authorize(ActionRequest $request, Order $order): bool
    {
        return $order->user_id === auth()->id();
    }

    public function asController(ActionRequest $request, Order $order)
    {
        try {
            $order = $this->handle($order);
            return new OrderResource($order->load('items.product'));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
