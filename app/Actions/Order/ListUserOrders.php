<?php

namespace App\Actions\Order;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Pagination\LengthAwarePaginator;
use Lorisleiva\Actions\Concerns\AsAction;

class ListUserOrders
{
    use AsAction;

    public function handle(int $userId): LengthAwarePaginator
    {
        return Order::where('user_id', $userId)
            ->whereNotIn('status', ['cart'])
            ->with(['items.product'])
            ->withCount('items')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    public function asController()
    {
        $orders = $this->handle(auth()->id());
        return OrderResource::collection($orders);
    }
}
