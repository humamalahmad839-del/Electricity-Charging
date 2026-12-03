<?php

namespace App\Http\Controllers\Web\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserController extends Controller
{
    public function index()
    {
        // جلب المستخدمين الذين يملكون أدوار إدارية (ليسوا سائقين)
        $admins = User::with('roles')->get();
        $roles = Role::all();

        return view('content.admin.users.index', compact('admins', 'roles'));
    }

    // إنشاء حساب موظف/مدير جديد
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:8',
            'role'      => 'required|exists:roles,name',
        ]);

        $user = User::create([
            'full_name' => $request->full_name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'status'    => 'active',
        ]);

        // إسناد الدور المختار للموظف
        $user->assignRole($request->role);

        return back()->with('success', 'Employee account created successfully.');
    }
}
