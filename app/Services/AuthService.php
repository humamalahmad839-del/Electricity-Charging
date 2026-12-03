<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class AuthService
{
    /**
     * تسجيل سائق جديد وإسناد الدور وإصدار التوكن
     */
    public function registerEVUser(array $data): array
    {
        $user = User::create([
            'full_name' => $data['full_name'],
            'phone'      => $data['phone'],
            'password'   => Hash::make($data['password']),
            'status'     => 'active',
        ]);

        $evUserRole = Role::where('name', 'ev-user')->where('guard_name', 'api')->first();

    if ($evUserRole) {
            $user->assignRole($evUserRole);
        }
        // إصدار التوكن
        $token = $user->createToken('ev_mobile_app')->plainTextToken;

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }

    /**
     * تسجيل دخول السائق برقم الموبايل
     */
    public function loginEVUser(array $credentials): array
    {
        $user = User::where('phone', $credentials['phone'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'phone' => ['بيانات الدخول غير صحيحة.'],
            ]);
        }

        $this->ensureUserIsActive($user);

        $token = $user->createToken('ev_mobile_app')->plainTextToken;

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }

    /**
     * تسجيل دخول الأدمن/السبورت بالبريد الإلكتروني
     */
    public function loginAdmin(array $credentials): array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['بيانات الدخول غير صحيحة.'],
            ]);
        }

        // التحقق من امتلاك دور إداري
        if (! $user->hasAnyRole(['super-admin', 'support-staff', 'station-manager'])) {
            throw ValidationException::withMessages([
                'email' => ['غير مصرح لك بالدخول إلى لوحة التحكم.'],
            ]);
        }

        $this->ensureUserIsActive($user);

        $token = $user->createToken('admin_dashboard')->plainTextToken;

        return [
            'user'  => $user->load('roles'),
            'token' => $token,
        ];
    }

    /**
     * تسجيل الخروج وإلغاء الـ Token الحالي
     */
    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    /**
     * التحقق من حالة الحساب
     */
    private function ensureUserIsActive(User $user): void
    {
        if ($user->status !== 'active') {
            throw ValidationException::withMessages([
                'status' => ['الحساب غير مفعّل أو محظور.'],
            ]);
        }
    }


    public function verifyOtp(array $data): array
    {
        $user = User::where('phone', $data['phone'])->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'phone' => ['رقم الهاتف غير مسجل لدينا.'],
            ]);
        }

        // هنا يتم فحص رمز الـ OTP (مثال تجريبي للتطوير: 123456)
        if ($data['otp_code'] !== '123456') {
            throw ValidationException::withMessages([
                'otp_code' => ['رمز التحقق غير صحيح.'],
            ]);
        }

        $user->forceFill([
            'phone_verified_at' => now(),
            'status'            => 'active',
        ])->save();

        $token = $user->createToken('ev_mobile_app')->plainTextToken;

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }

    /**
     * إعادة إرسال رمز الـ OTP
     */
    public function resendOtp(string $phone): void
    {
        $user = User::where('phone', $phone)->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'phone' => ['رقم الهاتف غير مسجل لدينا.'],
            ]);
        }

        // كود إرسال الـ SMS مستقبلاً عبر بوابة SMS
    }

    /**
     * طلب نسيت كلمة السر (إرسال رمز إعادة الضبط)
     */
    public function forgotPassword(string $identifier): void
    {
        $user = User::where('phone', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'identifier' => ['الحساب غير موجود.'],
            ]);
        }

        // توليد رمز إعادة الضبط وإرساله
    }

    /**
     * إعادة ضبط كلمة السر بواسطة الرمز
     */
    public function resetPassword(array $data): void
    {
        $user = User::where('phone', $data['phone'])->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'phone' => ['رقم الهاتف غير مسجل.'],
            ]);
        }

        $user->update([
            'password' => Hash::make($data['password']),
        ]);
    }

}