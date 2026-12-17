<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController
{
    public function login(Request $request)
    {
        if (!Auth::attempt($request->only('email','password'))) {
            return response()->json(['message'=>'Login gagal'],401);
        }

        return response()->json([
            'token' => $request->user()->createToken('api')->plainTextToken
        ]);
    }
}
