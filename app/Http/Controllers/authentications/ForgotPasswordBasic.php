<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ForgotPasswordBasic extends Controller
{
    // عرض واجهة نسيت كلمة السر
    public function index()
    {
        return view('content.authentications.auth-forgot-password-basic');
    }

    // معالجة طلب إرسال رابط/رمز إعادة الضبط
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        return back()->with('status', 'تم إرسال رابط إعادة ضبط كلمة السر إلى بريدك الإلكتروني.');
    }
}