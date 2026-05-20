<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
// custom token
// public function login(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     if (!Auth::attempt($request->only('email', 'password'))) {
    //         return response()->json([
    //             'message' => 'Invalid credentials'
    //         ], 401);
    //     }

    //     $user = Auth::user();

    //     // generate sama save token ke db
    //     $token = Str::random(60);
    //     $user->token = $token;
    //     $user->save();

    //     return response()->json([
    //         'message' => 'Login successful',
    //         'token' => $token,
    //         'user' => $user
    //     ]);
    // }

    //jwt token ver
public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (!$token = JWTAuth::attempt($credentials)) {
        return response()->json([
            'message' => 'Invalid credentials'
        ], 401);
    }

    $user = auth()->user(); // aman setelah attempt sukses

    return response()->json([
        'token' => $token,
        'user' => $user
    ]);
}

    // public function logout(Request $request)
    // {
    //     $user = $request->user;

    //     if (!$user) {
    //         return response()->json(['message' => 'Unauthenticated'], 401);
    //     }

    //     $user->token = null;
    //     $user->save();

    //     return response()->json([
    //         'message' => 'Logout successful'
    //     ]);
    // }

// jwt ver
public function logout(Request $request)
{
    try {
        JWTAuth::parseToken()->invalidate();

        return response()->json([
            'message' => 'Logout successful'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Invalid token'
        ], 401);
    }
}
}