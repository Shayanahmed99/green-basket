<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Stall;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    public function getProducts(Request $request)
    {
        $query = Product::with('stall');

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
                'id' => $product->id,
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
    
        $query = Stall::query();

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
        $stalls = Stall::withCount('products')
                    ->orderBy('products_count', 'desc')
                    ->limit(5)
                    ->get();

        return response()->json([
            'status' => 'success',
            'data' => $stalls
        ]);
    }

}
