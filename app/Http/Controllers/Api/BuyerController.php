<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Stall;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class BuyerController extends Controller
{
    public function cart(Request $request)
    {
        // The cart is intentionally stateless: the client posts its line items and
        // receives authoritative product/stall data before checkout.
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,product_id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);
        $ids = collect($data['items'])->pluck('product_id')->unique();
        return response()->json([
            'status' => 'success',
            'data' => Product::whereIn('product_id', $ids)
                ->whereHas('stall', fn ($query) => $query->where('status', 'approved'))
                ->with('stall')
                ->get(),
        ]);
    }

    public function checkout(Request $request)
    {
        $data = $request->validate(['items' => 'required|array|min:1', 'items.*.product_id' => 'required|integer', 'items.*.quantity' => 'required|integer|min:1']);
        $orders = DB::transaction(function () use ($data, $request) {
            $products = Product::whereIn('product_id', collect($data['items'])->pluck('product_id'))->lockForUpdate()->get()->keyBy('product_id');
            $grouped = collect($data['items'])->groupBy(fn ($item) => optional($products->get($item['product_id']))->stall_id);
            $created = [];
            foreach ($grouped as $stallId => $items) {
                abort_if(!$stallId || !Stall::whereKey($stallId)->where('status', 'approved')->exists(), 422, 'Stall is not approved.');
                $total = 0;
                foreach ($items as $item) {
                    $product = $products->get($item['product_id']);
                    abort_if(!$product || $product->stock < $item['quantity'], 422, 'Insufficient stock.');
                    $total += $product->price * $item['quantity'];
                }
                $order = Order::create(['stall_id' => $stallId, 'user_id' => $request->user()->user_id, 'total' => $total, 'status' => 'pending']);
                foreach ($items as $item) {
                    $product = $products->get($item['product_id']);
                    OrderItem::create(['order_id' => $order->order_id, 'product_id' => $product->product_id, 'quantity' => $item['quantity'], 'price' => $product->price]);
                    $product->decrement('stock', $item['quantity']);
                }
                $created[] = $order->load('orderItems.product', 'stall');
            }
            return $created;
        });
        return response()->json(['status' => 'success', 'data' => $orders], 201);
    }

    public function orders(Request $request)
    {
        return response()->json(['status' => 'success', 'data' => $request->user()->orders()->with('orderItems.product', 'stall')->latest()->get()]);
    }

    public function order(Order $order, Request $request)
    {
        abort_unless($order->user_id === $request->user()->user_id, 403);
        return response()->json(['status' => 'success', 'data' => $order->load('orderItems.product', 'stall')]);
    }
    public function getProducts(Request $request)
    {
        $query = Product::with('stall')->whereHas('stall', fn ($q) => $q->where('status', 'approved'));

        if ($request->has('category') && !empty($request->category)) {
            $categories = explode(',', $request->category);
            $query->whereIn('category', $categories);
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($request->search) . '%']);
        }

        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }

        $products = $query->get();

        $products = $products->map(function ($product) {
            return [
                // Keep both keys: the frontend uses id, while checkout submits product_id.
                'id' => $product->product_id,
                'product_id' => $product->product_id,
                'name' => $product->name,
                'price' => $product->price,
                'stock' => $product->stock,
                'unit' => $product -> unit,
                'category' => $product->category,
                'image_path' => $product->image_path,
                'stall_name' => $product->stall ? $product->stall->stall_name : 'Unknown Stall',
                'created_at' => $product->created_at,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $products
        ]);
    }

    public function getStalls(Request $request){
    
        $query = Stall::where('status', 'approved');

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->whereRaw('LOWER(stall_name) LIKE ?', ['%' . strtolower($search) . '%']);
        }

        $stalls = $query->get();

        return response()->json([
            'status' => 'success',
            'data' => $stalls
        ]);
    }

    public function getTopStalls(){
        $stalls = Stall::where('status', 'approved')->withCount('products')
                    ->orderBy('products_count', 'desc')
                    ->limit(5)
                    ->get();

        return response()->json([
            'status' => 'success',
            'data' => $stalls
        ]);
    }

}
