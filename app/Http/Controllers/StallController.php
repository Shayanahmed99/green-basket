<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stall;
use Illuminate\Support\Facades\Auth;

class StallController extends Controller
{
    public function showRegisterForm(){
        $user = auth()->user();

        if ($user->role !== 'seller'){
            abort(403, 'Unauthorized.');
        }
        return view('register-stall');
    }

    public function store(Request $request){

        $request->validate([
            'stall_name' => 'required|string|max:100',
            'description' => 'string',
            'location' => 'required|string|max:100',
            'image_path' => 'nullable|string',
        ]);

        $user = Auth::user();

        if ($user->stall) {
            return redirect()->route('seller.dashboard')
                         ->with('error', 'You already have a stall.');
        }

        $user->stall()->create([
            'stall_name' => $request->stall_name,
            'owner_name' => $user->full_name,
            'description'=> $request->description,
            'location'   => $request->location,
            'image_path' => $request->image_path,
        ]);

        return redirect()->route('seller.dashboard')
                         ->with('success', 'Stall registered successfully.');
    }
}
