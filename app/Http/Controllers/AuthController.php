<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Generate random token
        $token = Str::random(60);

        $user->update([
            'api_token' => hash('sha256', $token)
        ]);

        return response()->json([
            'message' => 'Login successful',
            'token' => $token
        ]);
    }

    // LOGOUT
    public function logout(Request $request)
    {
        $token = $request->header('Authorization');

        if (!$token) {
            return response()->json(['message' => 'Token required'], 401);
        }

        $hashedToken = hash('sha256', str_replace('Bearer ', '', $token));

        $user = User::where('api_token', $hashedToken)->first();

        if (!$user) {
            return response()->json(['message' => 'Invalid token'], 401);
        }

        $user->update([
            'api_token' => null
        ]);

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}