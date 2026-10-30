<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Stall;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller{

    public function showDashboard(){
        return view("admin-dashboard");
    }
    public function stats(){
        $totalStalls = Stall::count();
        $pendingStalls = Stall::where('status', 'pending')->count();
        $totalProducts = Product::count();
        $totalUsers = User::count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'totalStalls' => $totalStalls,
                'pendingStalls' => $pendingStalls,
                'totalProducts' => $totalProducts,
                'totalUsers' => $totalUsers,
            ],
        ]);
    }

    public function pendingStalls(){
        $stalls = Stall::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $stalls
        ]);
    }

    public function approveStall($id){
        $stall = Stall::findOrFail($id);
        $stall->status = 'approved';
        $stall->save();


        return response()->json([
            'status' => 'success',
            'message' => 'Stall approved successfully',
        ]);
    }

    public function rejectStall($id)
    {
        $stall = Stall::findOrFail($id);
        $stall->status = 'rejected';
        $stall->save();


        return response()->json([
            'status' => 'success',
            'message' => 'Stall rejected successfully',
            'stall' => $stall
        ]);
    }

    public function recentActivities(){
        $recentStalls = Stall::orderBy('updated_at', 'desc')->take(5)->get(['stall_name', 'owner_name', 'status']);
        $recentProducts = Product::orderBy('updated_at', 'desc')->take(5)->get(['name']);

        return response()->json([
            'status' => 'success',
            'data' => [
                'stalls' => $recentStalls,
                'products' => $recentProducts
            ],
        ]);
    }
}
