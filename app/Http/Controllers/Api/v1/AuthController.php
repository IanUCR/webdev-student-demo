<?php

namespace App\Http\Controllers\Api\v1;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'userName' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'userName' => $data['userName'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        $token = $user->createToken('render-evaluation')->plainTextToken;

        return response()->json([
            'message' => 'Cuenta creada',
            'token_type' => 'Bearer',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'userName' => $user->userName,
                'email' => $user->email,
                'coin' => $user->coin,
            ],
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Credenciales incorrectas',
            ], 401);
        }

        $token = $user->createToken('render-evaluation')->plainTextToken;

        return response()->json([
            'message' => 'Inicio de sesión correcto',
            'token_type' => 'Bearer',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'userName' => $user->userName,
                'email' => $user->email,
                'coin' => $user->coin,
            ],
        ]);
    }
}
