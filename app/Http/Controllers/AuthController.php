<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller{

    public function showLogin($role = 'buyer'){
        return view('login', ['role' => $role]);
    }

    public function login(Request $request){

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:buyer,seller,admin',
        ]);

        $credentials = $request->only('email', 'password');
        $role = $request->input('role');

        $adminEmail = "shayanahmedmalik99@gmail.com";
        $adminPassword = "ibrahim701";

        if($role === 'admin' && $credentials['email'] === $adminEmail && $credentials['password'] === $adminPassword){
            return redirect()->route('admin.dashboard', ['owner' => 'shayan']);
        }

        else{
            if (Auth::attempt($credentials)) {
                $user = Auth::user();

                if ($user->role !== $role) {
                    Auth::logout();
                    return redirect()->route('login', ['role' => $role])
                                    ->with('error', 'Unauthorized role.');
                }

                if ($user->role === 'seller'){
                    $user = Auth::user()->fresh();
                    if (!$user->stall){
                        return redirect()->route('stall-register');
                    }
                    return redirect()->route('seller.dashboard');
                } 
                else if($user->role === 'buyer'){
                    return redirect()->route('shop');
                }
            }

            return redirect()->route('login', ['role' => $role])
                            ->with('error', 'Invalid credentials.');
        }
    }

    public function logout(){
        $role = auth()->user()->role;
        Auth::logout();
        return redirect()->route('login', ['role' => $role]);
    }
}
