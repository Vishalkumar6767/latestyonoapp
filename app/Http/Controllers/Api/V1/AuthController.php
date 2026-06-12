<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Token-based authentication for the API/SPA admin area (Laravel Sanctum
 * personal access tokens). Stateless: clients send the issued bearer token in
 * the Authorization header.
 *
 * Endpoints:
 *   POST /api/v1/auth/login   (public)        -> { token, user }
 *   GET  /api/v1/auth/me      (auth:sanctum)  -> { user }
 *   POST /api/v1/auth/logout  (auth:sanctum)  -> revokes current token
 */
class AuthController extends Controller
{
    /**
     * Authenticate by credentials and issue a personal access token.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        /** @var User|null $user */
        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'These credentials do not match our records.',
            ], 422);
        }

        $deviceName = $credentials['device_name'] ?? 'spa-admin';

        // Fresh token per login; abilities can be scoped here if roles are added.
        $token = $user->createToken($deviceName)->plainTextToken;

        return response()->json([
            'success' => true,
            'token'   => $token,
            'user'    => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    /**
     * Return the currently authenticated user.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'user'    => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    /**
     * Revoke the token used to make this request (single-device logout).
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out.',
        ]);
    }
}
