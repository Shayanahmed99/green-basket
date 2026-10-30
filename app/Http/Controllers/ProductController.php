<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller{
    public function addproduct(){
        return view('add-product');
    }

    public function storeProduct(Request $request){
        $seller = auth()->user();
        $stall = $seller->stall;

        if (!$stall) {
            return response()->json(['message' => 'No stall found'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|in:piece,kg,liter,bottle',
            'category' => 'required|in:vegetables,fruits,grains,dairy,herbs,honey',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = Product::create([
            'stall_id' => $stall->stall_id,
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
            'stock' => $validated['stock'],
            'unit' => $validated['unit'],
            'category' => $validated['category'],
            'image_path' => $imagePath,
        ]);

        return redirect()->route('seller.dashboard');
    }

}
