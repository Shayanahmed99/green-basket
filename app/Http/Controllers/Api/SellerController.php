<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stall;
use App\Models\Product;
use App\Models\Order;

class SellerController extends Controller
{
    private function stall()
    {
        abort_unless(auth()->user()->stall, 403, 'No stall found.');
        return auth()->user()->stall;
    }

    public function storeProduct(Request $request)
    {
        $stall = $this->stall();
        $data = $request->validate(['name'=>'required|string|max:100','price'=>'required|numeric|min:0','description'=>'nullable|string','stock'=>'required|integer|min:0','unit'=>'required|string|max:20','category'=>'required|string|max:20','image_path'=>'nullable|string']);
        return response()->json(['status'=>'success','data'=>$stall->products()->create($data)], 201);
    }

    public function updateProduct(Request $request, Product $product)
    {
        abort_unless($product->stall_id === $this->stall()->stall_id, 403);
        $data = $request->validate(['name'=>'sometimes|string|max:100','price'=>'sometimes|numeric|min:0','description'=>'nullable|string','stock'=>'sometimes|integer|min:0','unit'=>'sometimes|string|max:20','category'=>'sometimes|string|max:20','image_path'=>'nullable|string']);
        $product->update($data);
        return response()->json(['status'=>'success','data'=>$product->fresh()]);
    }

    public function destroyProduct(Product $product)
    {
        abort_unless($product->stall_id === $this->stall()->stall_id, 403);
        $product->delete();
        return response()->json(['status'=>'success']);
    }

    public function orders()
    {
        return response()->json(['status'=>'success','data'=>$this->stall()->orders()->with('orderItems.product','user')->latest()->get()]);
    }

    public function updateOrder(Request $request, Order $order)
    {
        abort_unless($order->stall_id === $this->stall()->stall_id, 403);
        $data = $request->validate(['status'=>'required|in:pending,confirmed,preparing,ready,completed,cancelled']);
        abort_if($order->status === 'completed' && $data['status'] !== 'completed', 422, 'Completed orders cannot change.');
        if ($data['status'] === 'cancelled' && $order->status !== 'cancelled') {
            $order->load('orderItems');
            foreach ($order->orderItems as $item) {
                Product::whereKey($item->product_id)->increment('stock', $item->quantity);
            }
        }
        $order->update($data);
        return response()->json(['status'=>'success','data'=>$order]);
    }
    public function stats(Request $request)
    {
        $seller = auth()->user();
        $stall = $seller->stall;
        if (!$stall) return response()->json(['message' => 'No stall found'], 403);

        $totalProducts = $stall->products()->count();
        $totalOrders = $stall->orders()->count();
        $lowStock = $stall->products()->where('stock', '<', 5)->count();

        $recentOrders = $stall->orders()
                              ->latest()
                              ->take(5)
                              ->get()
                              ->map(function($order) {
                                  return [
                                      'order_id' => $order->order_id,
                                      'customer_name' => $order->user->full_name ?? 'Guest',
                                      'status' => $order->status,
                                      'total' => $order->total,
                                  ];
                              });

        return response()->json([
            'seller' => [
                'full_name' => $seller->full_name,
            ],
            'stall' => [
                'stall_name' => $stall->stall_name,
                'location' => $stall->location,
                'status' => $stall->status,
            ],
            'stats' => [
                'total_products' => $totalProducts,
                'total_orders' => $totalOrders,
                'low_stock' => $lowStock,
            ],
            'recent_orders' => $recentOrders,
        ]);
    }

    public function products(Request $request){
        $seller = auth()->user();
        $stall = $seller->stall;

        if (!$stall) {
            return response()->json(['message' => 'No stall found'], 403);
        }

        $products = $stall->products()->get();

        return response()->json([
            'products' => $products,
        ]);
    }

}
