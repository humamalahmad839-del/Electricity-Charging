<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterBasic extends Controller
{
    // عرض واجهة إنشاء الحساب
    public function index()
    {
        return view('content.authentications.auth-register-basic');
    }

    // معالجة إنشاء حساب جديد من المتصفح
    public function register(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'terms'    => 'accepted',
        ]);

        $user = User::create([
            'full_name' => $validated['full_name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'status'     => 'active',
        ]);

        // إسناد دور سائق أو أدمن حسب الحاجة
        if (method_exists($user, 'assignRole')) {
            $user->assignRole('ev-user');
        }

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'تم إنشاء الحساب بنجاح');
    }
}
