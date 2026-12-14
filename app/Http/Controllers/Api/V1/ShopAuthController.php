<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ConsumerAuthService;
use Illuminate\Http\Request;

class ShopAuthController extends Controller
{
    public function __construct(protected ConsumerAuthService $authService)
    {
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $payload = $this->authService->login($data['email'], $data['password']);

        return response()->json($payload);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:125',
            'phone'    => 'required|string|max:30',
            'password' => 'required|string|min:6',
            'address'  => 'nullable|string|max:225',
            'zipcode'  => 'nullable|string|max:50',
        ]);

        $payload = $this->authService->register($data);

        return response()->json($payload, 201);
    }

    public function exchange(Request $request)
    {
        $bearer = $request->bearerToken() ?: (string) $request->input('token', '');
        if ($bearer === '') {
            return response()->json(['message' => 'Authentication token is required.'], 422);
        }

        return response()->json($this->authService->exchangeFromViLabToken($bearer));
    }

    public function me(Request $request)
    {
        return response()->json([
            'user' => $this->authService->formatConsumer($request->user()),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'phone'   => 'required|string|max:30',
            'address' => 'nullable|string|max:225',
            'zipcode' => 'nullable|string|max:50',
        ]);

        $user = $this->authService->updateProfile($request->user(), $data);

        return response()->json([
            'message' => 'Profile updated successfully.',
            'user'    => $user,
        ]);
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request->user());

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }
}
