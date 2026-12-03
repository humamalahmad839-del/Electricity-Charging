<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\EVRegisterRequest;
use App\Http\Requests\Api\V1\Auth\EVLoginRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

class EVAuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}

    public function register(EVRegisterRequest $request)
    {
        $result = $this->authService->registerEVUser($request->validated());

        return response()->json([
            'message'      => 'تم إنشاء حساب السائق بنجاح، يرجى تفعيل الـ OTP',
            'access_token' => $result['token'],
            'user'         => $result['user'],
        ], 201);
    }

    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'phone'    => 'required|string',
            'otp_code' => 'required|string|size:6',
        ]);

        $result = $this->authService->verifyOtp($validated);

        return response()->json([
            'message'      => 'تم تفعيل الحساب بنجاح',
            'access_token' => $result['token'],
            'user'         => $result['user'],
        ]);
    }

    public function resendOtp(Request $request)
    {
        $request->validate(['phone' => 'required|string']);

        $this->authService->resendOtp($request->phone);

        return response()->json(['message' => 'تم إعادة إرسال رمز التحقق بنجاح']);
    }

    public function login(EVLoginRequest $request)
    {
        $result = $this->authService->loginEVUser($request->validated());

        return response()->json([
            'message'      => 'تم تسجيل الدخول بنجاح',
            'access_token' => $result['token'],
            'token_type'   => 'Bearer',
            'user'         => $result['user'],
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['phone' => 'required|string']);

        $this->authService->forgotPassword($request->phone);

        return response()->json(['message' => 'تم إرسال رمز إعادة ضبط كلمة السر']);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'phone'    => 'required|string',
            'code'     => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $this->authService->resetPassword($validated);

        return response()->json(['message' => 'تم تغيير كلمة السر بنجاح']);
    }

    public function me(Request $request)
    {
        return response()->json([
            'data' => $request->user()->load('roles'),
        ]);
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request->user());

        return response()->json(['message' => 'تم تسجيل الخروج بنجاح']);
    }
}