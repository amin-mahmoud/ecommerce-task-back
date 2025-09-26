<?php

namespace App\Actions\Product;

use App\Models\Product;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class DeleteProduct
{
    use AsAction;

    public function handle(Product $product): bool
    {
        // Check if product is in any pending orders
        $pendingOrders = $product->orderItems()
            ->whereHas('order', function ($query) {
                $query->whereIn('status', ['pending', 'cart']);
            })->count();

        if ($pendingOrders > 0) {
            throw new \Exception('Cannot delete product with pending orders');
        }

        return $product->delete();
    }

    public function authorize(ActionRequest $request): bool
    {
        return $request->user()->isAdmin();
    }

    public function asController(ActionRequest $request, Product $product)
    {
        try {
            $this->handle($product);
            return response()->json(['message' => 'Product deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
