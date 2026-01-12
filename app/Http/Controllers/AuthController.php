<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ======================
    // REGISTER
    // ======================
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role'     => 'required'
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        // 🔑 LOGIN OTOMATIS + JWT
        $token = auth('api')->login($user);

        return response()->json([
            'message' => 'Register berhasil',
            'token'   => $token,
            'type'    => 'Bearer',
            'user'    => $user
        ], 201);
    }

    // ======================
    // LOGIN
    // ======================
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!Auth::guard('api')->attempt($credentials)) {
            return response()->json([
                'message' => 'Email atau password salah'
            ], 401);
        }

        $user  = Auth::guard('api')->user();
        $token = auth('api')->login($user);

        return response()->json([
            'message' => 'Login berhasil',
            'token'   => $token,
            'type'    => 'Bearer'
        ]);
    }

    // ======================
    // ME (PROFILE)
    // ======================
    public function me()
    {
        return response()->json(auth('api')->user());
    }

    // ======================
    // LOGOUT (JWT)
    // ======================
    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Logout berhasil'
        ]);
    }
}
