<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stall;

class SellerController extends Controller
{
    public function stats(Request $request)
    {
        $seller = auth()->user();
        $stall = $seller->stall;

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
