<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request (API login).
     */
    public function store(LoginRequest $request)
    {
        // Validate credentials
        $request->authenticate();

        $user = Auth::user();

        // Create Sanctum token
        $token = $user->createToken('auth_token')->plainTextToken;
      


        return response()->json([
            'message' => 'Login successful ✅',
            'user' => $user,
            'token' => $token
        ], 200);
    }

    /**
     * Destroy an authenticated session (API logout).
     */
    public function destroy(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully ✅']);
    }
}
