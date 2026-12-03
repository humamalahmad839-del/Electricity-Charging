<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // إعادة تنظيم الكاش الخاص بـ Spatie
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. قائمة الموارد القياسية للنظام بنمط resource.action
        $resources = [
            'users'        => ['view', 'create', 'update', 'delete'],
            'stations'     => ['view', 'create', 'update', 'delete'],
            'chargers'     => ['view', 'create', 'update', 'delete'],
            'reservations' => ['view', 'create', 'update', 'delete'],
            'sessions'     => ['view', 'create', 'update', 'delete'],
            'pricing'      => ['view', 'create', 'update', 'delete'],
            'payments'     => ['view', 'create', 'update', 'delete'],
            'tickets'      => ['view', 'create', 'update', 'delete'],
            'roles'        => ['view', 'create', 'update', 'delete'],
            'reports'      => ['view'],
        ];

        // إنشاء جميع الصلاحيات في النظام لـ API و WEB
        foreach ($resources as $resource => $actions) {
            foreach ($actions as $action) {
                $permissionName = "{$resource}.{$action}";
                Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'web']);
                Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'api']);
            }
        }

        // 2. إنشاء الأدوار الافتراضية الثابتة (Default Roles)
        $superAdminRole     = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $supportStaffRole   = Role::firstOrCreate(['name' => 'support-staff', 'guard_name' => 'web']);
        $stationManagerRole = Role::firstOrCreate(['name' => 'station-manager', 'guard_name' => 'web']);
        $evUserRole         = Role::firstOrCreate(['name' => 'ev-user', 'guard_name' => 'api']);

        // 3. تحديد صلاحيات دور السائق (ev-user)
        $evUserPermissions = [
            'stations.view',      // استعراض المحطات
            'chargers.view',      // استعراض الشواحن
            'reservations.view',  // عرض حجوزاته
            'reservations.create', // إنشاء حجز
            'reservations.update', // تعديل حجزه
            'reservations.delete', // إلغاء حجزه
            'sessions.view',      // عرض جلساته
            'sessions.create',    // بدء جلسة
            'sessions.update',    // إيقاف جلسة
            'payments.view',      // عرض معاملاته
            'payments.create',    // دفع قيمة الجلسة
            'tickets.view',       // عرض تذاكره
            'tickets.create',     // إنشاء تذكرة
        ];

        $evUserRole->syncPermissions($evUserPermissions);

        // 4. تحديد صلاحيات مدير المحطة (station-manager)
        $stationManagerRole->syncPermissions([
            'stations.view',
            'stations.update',
            'chargers.view',
            'chargers.create',
            'chargers.update',
            'reservations.view',
            'sessions.view',
            'reports.view',
        ]);

        // 5. تحديد صلاحيات الدعم الفني (support-staff)
        $supportStaffRole->syncPermissions([
            'users.view',
            'stations.view',
            'reservations.view',
            'reservations.update',
            'reservations.delete',
            'sessions.view',
            'sessions.update',
            'tickets.view',
            'tickets.create',
            'tickets.update',
            'payments.view',
        ]);

        // 6. إعطاء مدير النظام (super-admin) جميع الصلاحيات بالكامل
        $superAdminRole->syncPermissions(Permission::where('guard_name', 'web')->get());

        // 7. إنشاء أول حساب Super Admin متوافق مع المايجريشن الجديدة
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@ecar-stations.com'],
            [
                'full_name'        => 'Super_Admin',
                'password'          => Hash::make('SuperAdminSecretPassword123!'),
                'status'            => 'active',
                'email_verified_at' => now(),
                'phone_verified_at' => now(),
            ]
        );

        $superAdmin->assignRole($superAdminRole);
    }
}
