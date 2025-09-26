<?php

namespace App\Actions\Cart;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class CheckoutCart
{
    use AsAction;

    public function handle(int $userId, string $shippingAddress, string $shippingPhone): Order
    {
        return DB::transaction(function () use ($userId, $shippingAddress, $shippingPhone) {
            $cart = Order::where('user_id', $userId)
                ->where('status', 'cart')
                ->with('items.product')
                ->firstOrFail();

            if ($cart->items->isEmpty()) {
                throw new \Exception('Cart is empty');
            }

            // Check inventory for all items
            foreach ($cart->items as $item) {
                if ($item->product->inventory_count < $item->quantity) {
                    throw new \Exception("Insufficient inventory for {$item->product->name}");
                }
            }

            // Update inventory
            foreach ($cart->items as $item) {
                $item->product->decrement('inventory_count', $item->quantity);
            }

            // Update cart to completed order
            $cart->update([
                'status' => 'completed',
                'shipping_address' => $shippingAddress,
                'shipping_phone' => $shippingPhone,
            ]);

            return $cart;
        });
    }

    public function authorize(ActionRequest $request): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'shipping_address' => 'required|string',
            'shipping_phone' => 'required|string|max:20',
        ];
    }

    public function asController(ActionRequest $request)
    {
        try {
            $order = $this->handle(
                auth()->id(),
                $request->validated('shipping_address'),
                $request->validated('shipping_phone')
            );

            return new OrderResource($order->load('items.product'));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
