<?php

namespace App\Http\Controllers;

use App\Models\OrderProduct;
use Illuminate\Http\Request;

class OrderProductController extends Controller
{
    public function index()
    {
        $orderProducts = OrderProduct::with([
                'order:id,user_id,date',
                'product:id,name,price',
            ])
            ->orderByDesc('id')
            ->paginate(10);

        return response()->json($orderProducts);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id'   => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        // Prevent duplicate line items — update quantity if already exists
        $orderProduct = OrderProduct::updateOrCreate(
            [
                'order_id'   => $validated['order_id'],
                'product_id' => $validated['product_id'],
            ],
            ['quantity' => $validated['quantity']]
        );

        return response()->json(
            $orderProduct->load(['order:id,user_id,date', 'product:id,name,price']),
            201
        );
    }

    public function show(OrderProduct $orderProduct)
    {
        return response()->json(
            $orderProduct->load(['order:id,user_id,date', 'product:id,name,price'])
        );
    }

    public function update(Request $request, OrderProduct $orderProduct)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $orderProduct->update($validated);

        return response()->json(
            $orderProduct->load(['order:id,user_id,date', 'product:id,name,price'])
        );
    }

    public function destroy(OrderProduct $orderProduct)
    {
        $orderProduct->delete();

        return response()->json(['message' => 'Order item removed successfully.']);
    }
}
