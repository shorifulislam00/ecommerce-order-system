<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\LoginRequest;
use App\Http\Requests\Api\V1\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends BaseController
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'customer',
            'company_name' => $request->company_name,
            'address' => $request->address,
            'phone' => $request->phone,
        ]);

        $token = auth()->login($user);

        return $this->success([
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => 60 * 60 // 1 hour in seconds
        ], 'User registered successfully', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only(['email', 'password']);

        if (!$token = auth()->attempt($credentials)) {
            return $this->error('Invalid credentials', 401);
        }

        return $this->success([
            'user' => auth()->user(),
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => 60 * 60 // 1 hour in seconds
        ], 'Login successful');
    }

    public function logout(): JsonResponse
    {
        auth()->logout();
        return $this->success(null, 'Successfully logged out');
    }

    public function refresh(): JsonResponse
    {
        return $this->success([
            'access_token' => auth()->refresh(),
            'token_type' => 'bearer',
            'expires_in' => 60 * 60 // 1 hour in seconds
        ], 'Token refreshed successfully');
    }

    public function me(): JsonResponse
    {
        return $this->success(auth()->user());
    }
}