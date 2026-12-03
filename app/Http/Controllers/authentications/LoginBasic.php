<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\AdminLoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginBasic extends Controller
{
    // عرض واجهة تسجيل الدخول الخاصة بالقالب
    public function index()
    {
        return view('content.authentications.auth-login-basic');
    }


    public function login(Request $request)
    {
        $request->validate([
            'email-username' => 'required|string',
            'password'       => 'required|string',
        ]);

        $loginInput = $request->input('email-username');

        // تحديد ما إذا كان المدخل بريد إلكتروني أم رقم هاتف/اسم مستخدم
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        if ($fieldType === 'phone') {
            return back()->withErrors([
                'email-username' => 'تسجيل الدخول غير مصرح به عبر رقم الهاتف. ',
            ])->onlyInput('email-username');
        }

        $credentials = [
            'email' => $loginInput,
            'password' => $request->password,
        ];
        // محاولة تسجيل الدخول عبر جلسة الويب (Web Session)
        if (Auth::attempt($credentials, $request->has('remember-me'))) {
            $user = Auth::user();
            if ($user->hasRole('ev-driver')){
                
                Auth::logout();
                return back()->withErrors([
                    'email-username' => 'تسجيل الدخول غير مصرح به لحسابات السائقين. ',
                ])->onlyInput('email-username');
            }
                $request->session()->regenerate();

            return redirect()->intended('/');
        } 
            return back()->withErrors([
                'email-username' => 'بيانات الدخول غير صحيحة.',
            ])->onlyInput('email-username');
           
                
    }
}
