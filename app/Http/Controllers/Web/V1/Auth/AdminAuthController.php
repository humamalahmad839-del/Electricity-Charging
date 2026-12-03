<?php

namespace App\Http\Controllers\Web\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\AdminLoginRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}

    public function login(AdminLoginRequest $request)
    {
        $result = $this->authService->loginAdmin($request->validated());

        return response()->json([
            'message'      => 'تم تسجيل دخول بنجاح',
            'access_token' => $result['token'],
            'token_type'   => 'Bearer',
            'user'         => $result['user'],
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'data' => $request->user()->load('roles', 'permissions'),
        ]);
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request->user());

        return response()->json(['message' => 'تم تسجيل الخروج بنجاح']);
    }
}
