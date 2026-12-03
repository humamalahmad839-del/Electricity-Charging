<?php

namespace App\Http\Controllers\Web\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        $users = User::all(); // جلب كافة المستخدمين لإسناد الأدوار لهم

        return view('content.admin.roles.index', compact('roles', 'permissions', 'users'));
    }

    // إنشاء دور جديد مع إسناد الصلاحيات له
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|unique:roles,name',
            'permissions' => 'nullable|array',
        ]);

        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);

        if (!empty($request->permissions)) {
            $role->syncPermissions($request->permissions);
        }

        return back()->with('success', 'تم إنشاء الدور وإسناد الصلاحيات بنجاح.');
    }

    // تحديث صلاحيات دور معين
    // public function update(Request $request, Role $role)
    // {
    //     $request->validate([
    //         'name'        => 'required|string|unique:roles,name,' . $role->id,
    //         'permissions' => 'nullable|array',
    //     ]);

    //     $role->update(['name' => $request->name]);
    //     $role->syncPermissions($request->permissions ?? []);

    //     return back()->with('success', 'تم تعديل صلاحيات الدور بنجاح.');
    // }

    protected array $defaultRoles = [
        'super-admin',
        'support-staff',
        'station-manager',
        'ev-user',
    ];

    public function updateRole(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        // 1. منع تغيير أسماء الأدوار الافتراضية إذا حاول المستخدم تعديل الاسم
        if (in_array($role->name, $this->defaultRoles) && $request->name !== $role->name) {
            return back()->with('error', 'عفواً، لا يمكن تغيير أسماء الأدوار الافتراضية للنظام لحماية حماية المسارات (Middleware).');
        }

        $request->validate([
            'name'        => 'required|string|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array',
        ]);

        // 2. تحديث الاسم فقط إذا كان الدور مخصصاً (Custom Role)
        if (!in_array($role->name, $this->defaultRoles)) {
            $role->update(['name' => $request->name]);
        }

        // 3. تحديث الصلاحيات المربوطة بالدور
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return back()->with('success', 'تم تحديث الدور والصلاحيات بنجاح.');
    }

    public function destroyRole($id)
{
    // 1. التحقق من صلاحية الحذف للمستخدم الحالي عبر Spatie
    if (!auth()->user()->can('roles.delete') && !auth()->user()->hasRole('super-admin')) {
        return back()->with('error', 'ليس لديك الصلاحية الكافية لحذف الأدوار.');
    }

    $role = Role::findOrFail($id);

    // 2. حظر حذف الأدوار الافتراضية للسيستم
    $defaultRoles = ['super-admin', 'support-staff', 'station-manager', 'ev-user'];
    if (in_array($role->name, $defaultRoles)) {
        return back()->with('error', 'عفواً، لا يمكن حذف الأدوار الأساسية الخاصة بالنظام.');
    }

    // 3. التحقق من شرط عدم وجود مستخدمين مرتبطين بهذا الدور
    if ($role->users()->exists()) {
        return back()->with('error', 'لا يمكن حذف هذا الدور لأنه مرتبط بمستخدمين حاليين.');
    }

    $role->delete();

    return back()->with('success', 'تم حذف الدور بنجاح.');
}

    // إسناد دور لموظف/أدمن معين
    public function assignRoleToUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role'    => 'required|exists:roles,name',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->syncRoles([$request->role]);

        return back()->with('success', 'تم تغيير دور الموظف بنجاح.');
    }
}
