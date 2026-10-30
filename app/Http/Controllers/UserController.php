<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function showsignup(){
        return view('signup');
    }

    public function signup(Request $request){
        // dd($request->all());
        $request->validate([
            'full_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:buyer,seller',
        ]);

        User::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->role,
        ]);

        return redirect()->route('login', ['role' => $request->role]);


    }

}
