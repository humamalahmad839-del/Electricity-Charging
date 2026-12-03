<?php

use App\Http\Controllers\Web\V1\Admin\AdminUserController;
use App\Http\Controllers\Web\V1\Admin\AdminVehicleController;
use App\Http\Controllers\Web\V1\Admin\ChargerController;
use App\Http\Controllers\Web\V1\Admin\ConnectorController;
use App\Http\Controllers\Web\V1\Admin\LocationController;
use App\Http\Controllers\Web\V1\Admin\RolePermissionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\authentications\ForgotPasswordBasic;
use App\Http\Controllers\FcmController;
use App\Http\Controllers\pages\AccountSettingsAccount;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\Web\V1\Admin\ChargingSessionManagementController;
use App\Http\Controllers\Web\V1\Admin\ReservationManagementController;
use App\Http\Controllers\Web\V1\Admin\StationController;

// 1. مسارات الزوار (غير المسجلين)
Route::middleware('guest')->group(function () {
    // إعطاء اسم 'login' ليفهمه لارافيل تلقائياً عند التوجيه للحماية
    Route::get('/auth/login-basic', [LoginBasic::class, 'index'])->name('login');
    Route::post('/auth/login-basic', [LoginBasic::class, 'login'])->name('auth-login-basic');

    Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])->name('auth-register-basic');
    Route::post('/auth/register-basic', [RegisterBasic::class, 'register'])->name('auth-register-basic-post');

    Route::get('/auth/forgot-password-basic', [ForgotPasswordBasic::class, 'index'])->name('auth-reset-password-basic');
    Route::post('/auth/forgot-password-basic', [ForgotPasswordBasic::class, 'sendResetLink'])->name('auth-reset-password-basic-post');
});

Route::middleware(['auth', 'role:super-admin'])->prefix('admin')->group(function () {
    // إدارة الموظفين ومدراء النظام
    Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->name('admin.users.store');
});


Route::middleware(['auth'])->prefix('admin')->group(function () {

    // مسارات خاصة بالسوبر أدمن فقط لإدارة الأدوار والموظفين
    Route::middleware(['role:super-admin'])->group(function () {
        Route::get('/roles', [RolePermissionController::class, 'index'])->name('admin.roles.index');
        Route::post('/roles', [RolePermissionController::class, 'store'])->name('admin.roles.store');
        Route::patch('/roles/{id}', [RolePermissionController::class, 'updateRole'])->name('admin.roles.update');
        Route::post('/assign-role', [RolePermissionController::class, 'assignRoleToUser'])->name('admin.assign-role');
        Route::delete('roles/{id}', [RolePermissionController::class, 'destroyRole'])->name('roles.destroy');
        });

});


// 2. المسارات المحمية (تتطلب تسجيل دخول إجباري)
Route::middleware(['auth'])->group(function () {

    // مسارات الملف الشخصي والإعدادات
Route::get('/account/settings', [AccountSettingsAccount::class, 'index'])->name('pages-account-settings-account');
Route::post('/account/settings/profile', [AccountSettingsAccount::class, 'updateProfile'])->name('account-update-profile');
Route::post('/account/settings/password', [AccountSettingsAccount::class, 'updatePassword'])->name('account-update-password');


    Route::get('/', [Analytics::class, 'index'])->name('dashboard');

    Route::post('/auth/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('auth-logout');

     
    Route::prefix('admin')->group(function () {

        Route::get('/stations', function () {
            return view('content.pages.pages-misc-under-maintenance');
        })->name('admin.stations');

        Route::get('/vehicles', [AdminVehicleController::class, 'index'])->name('admin.vehicles.index');
        Route::get('/vehicles/{vehicle}', [AdminVehicleController::class, 'show'])->name('admin.vehicles.show');
        Route::get('/vehicles/{vehicle}/edit', [AdminVehicleController::class, 'edit'])->name('admin.vehicles.edit');
        Route::patch('/vehicles/{vehicle}', [AdminVehicleController::class, 'update'])->name('admin.vehicles.update');
        Route::delete('/vehicles/{vehicle}', [AdminVehicleController::class, 'destroy'])->name('admin.vehicles.destroy');

       

        Route::name('admin.')->middleware(['auth'])->group(function () {
    
    // 1. عرض جدول جميع المواقع
    Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');

    // 2. صفحة إنشاء موقع جديد (Form)
    Route::get('/locations/create', [LocationController::class, 'create'])->name('locations.create');

    // 3. حفظ الموقع الجديد في قاعدة البيانات (Store)
    Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');

    // 4. عرض تفاصيل موقع معين (Show)
    Route::get('/locations/{location}', [LocationController::class, 'show'])->name('locations.show');

    // 5. صفحة تعديل موقع معين (Edit Form)
    Route::get('/locations/{location}/edit', [LocationController::class, 'edit'])->name('locations.edit');

    // 6. تحديث بيانات الموقع في قاعدة البيانات (Update)
    Route::put('/locations/{location}', [LocationController::class, 'update'])->name('locations.update');
    // أو يمكنك استخدام PATCH حسب رغبتك: Route::patch('/locations/{location}', ...);

    // 7. حذف الموقع (Destroy)
    Route::delete('/locations/{location}', [LocationController::class, 'destroy'])->name('locations.destroy');

    });

    Route::get('/chargers', [ChargerController::class, 'index'])->name('admin.chargers.index');
    Route::get('/chargers/create', [ChargerController::class, 'create'])->name('admin.chargers.create');
    Route::post('/chargers', [ChargerController::class, 'store'])->name('admin.chargers.store');
    Route::get('/chargers/{charger}/edit', [ChargerController::class, 'edit'])->name('admin.chargers.edit');
    Route::put('/chargers/{charger}', [ChargerController::class, 'update'])->name('admin.chargers.update');
    Route::delete('/chargers/{charger}', [ChargerController::class, 'destroy'])->name('admin.chargers.destroy');


    Route::get('/connectors', [ConnectorController::class, 'index'])->name('admin.connectors.index');
    Route::get('/connectors/create', [ConnectorController::class, 'create'])->name('admin.connectors.create');
    Route::post('/connectors', [ConnectorController::class, 'store'])->name('admin.connectors.store');
    Route::get('/connectors/{connector}/edit', [ConnectorController::class, 'edit'])->name('admin.connectors.edit');
    Route::put('/connectors/{connector}', [ConnectorController::class, 'update'])->name('admin.connectors.update');
    Route::delete('/connectors/{connector}', [ConnectorController::class, 'destroy'])->name('admin.connectors.destroy');

    

    Route::get('/stations', [StationController::class, 'index'])->name('admin.stations.index');
    Route::get('/stations/create', [StationController::class, 'create'])->name('admin.stations.create');
    Route::post('/stations', [StationController::class, 'store'])->name('admin.stations.store');
    Route::get('/stations/{station}/edit', [StationController::class, 'edit'])->name('admin.stations.edit');
    Route::put('/stations/{station}', [StationController::class, 'update'])->name('admin.stations.update');
    Route::delete('/stations/{station}', [StationController::class, 'destroy'])->name('admin.stations.destroy');


Route::middleware(['auth'])->group(function () {

    // عرض جدول الحجوزات الكلي
    Route::get('/reservations', [ReservationManagementController::class, 'index'])->name('admin.reservations.index');
    
    // إلغاء الحجز بواسطة الإدارة
    Route::post('/reservations/{id}/cancel', [ReservationManagementController::class, 'cancelByAdmin'])->name('admin.reservations.cancel');
    
    // فك حظر المستخدم
    Route::post('/users/{id}/unblock', [ReservationManagementController::class, 'unblockUser'])->name('admin.users.unblock');
});

Route::middleware(['auth'])->group(function () {
    
    // 1. عرض كافة جلسات الشحن والجلسات التي بلغت Target SOC
    Route::middleware(['can:sessions.view'])->group(function () {
        Route::get('/sessions', [ChargingSessionManagementController::class, 'index'])
            ->name('admin.sessions.index');
            
        Route::get('/sessions/needs-stop', [ChargingSessionManagementController::class, 'needsStop'])
            ->name('admin.sessions.needs_stop');
    });

    // 2. تأكيد الوصول وبدء جلسة الشحن الفعلية
    Route::post('/sessions/start/{reservation}', [ChargingSessionManagementController::class, 'startFromReservation'])
        ->middleware('can:sessions.create')
        ->name('admin.sessions.start');

    // 3. إيقاف الشحن يدوياً عبر مدير المحطة
    Route::post('/sessions/{id}/stop', [ChargingSessionManagementController::class, 'stopCharging'])
        ->middleware('can:sessions.update')
        ->name('admin.sessions.stop');

    // 4. تأكيد مغادرة السيارة وحساب الفاتورة النهائية
    Route::post('/sessions/{id}/confirm-departure', [ChargingSessionManagementController::class, 'confirmDeparture'])
        ->middleware('can:sessions.update')
        ->name('admin.sessions.confirm_departure');
});

   Route::middleware(['auth', 'role:super-admin|station-staff'])->prefix('admin')->name('admin.')->group(function () {
    // مسار بدء جلسة الشحن من الحجز المؤكد
    Route::post('/reservations/{reservation}/start-session', [ChargingSessionManagementController::class, 'startCharging'])
        ->name('sessions.start')
        ->middleware(['permission:sessions.create']);
}); 

    Route::middleware(['auth'])->group(function () {
    // بدء الدفع لجلسة شحن محددة
    Route::post('/charging-sessions/{session}/pay', [StripeController::class, 'checkout'])->name('stripe.checkout');
    
    // صفحة النجاح والإلغاء بعد الدفع
    Route::get('/stripe/success/{session}', [StripeController::class, 'success'])->name('stripe.success');
    Route::get('/stripe/cancel/{session}', [StripeController::class, 'cancel'])->name('stripe.cancel');
});

        Route::post('/fcm/register-token', [FcmController::class, 'storeToken'])->middleware('auth')->name('fcm.store');
        Route::get('send', [FcmController::class, 'send']);


        Route::get('/drivers', function () {
            return 'صفحة إدارة السائقين (قيد الإنشاء)';
        })->name('admin.drivers');

        Route::get('/admins', function () {
            return 'صفحة إدارة مدراء النظام والدعم (قيد الإنشاء)';
        })->name('admin.admins');

        Route::get('/reports', function () {
            return 'صفحة التقارير والمالية (قيد الإنشاء)';
        })->name('admin.reports');

        Route::get('/settings', function () {
            return 'صفحة إعدادات النظام (قيد الإنشاء)';
        })->name('admin.settings');
    });
});