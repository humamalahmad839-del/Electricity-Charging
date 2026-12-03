<?php

use App\Http\Controllers\APi\ChargerController;
use App\Http\Controllers\Api\ConnectorController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\StationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Auth\EVAuthController;
use App\Http\Controllers\Api\V1\Admin\AdminManagementController;
use App\Http\Controllers\Web\V1\Admin\RolePermissionController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\Web\V1\Auth\AdminAuthController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');




Route::prefix('v1')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | 1. EV User Authentication Routes (Phone + Password)
    |--------------------------------------------------------------------------
    */
    Route::prefix('auth')->group(function () {
        Route::post('register', [EVAuthController::class, 'register']);
        Route::post('verify-otp', [EVAuthController::class, 'verifyOtp']);
        Route::post('resend-otp', [EVAuthController::class, 'resendOtp']);
        Route::post('login', [EVAuthController::class, 'login']);
        Route::post('forgot-password', [EVAuthController::class, 'forgotPassword']);
        Route::post('reset-password', [EVAuthController::class, 'resetPassword']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [EVAuthController::class, 'logout']);
            Route::get('me', [EVAuthController::class, 'me']);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | 2. Admin / Support Staff Authentication Routes (Email + Password)
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin/auth')->group(function () {
        Route::post('login', [AdminAuthController::class, 'login']);
        Route::post('forgot-password', [AdminAuthController::class, 'forgotPassword']);
        Route::post('reset-password', [AdminAuthController::class, 'resetPassword']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [AdminAuthController::class, 'logout']);
            Route::get('me', [AdminAuthController::class, 'me']);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | 3. Admin Management & Dashboard RBAC Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->middleware(['auth:sanctum', 'role:super-admin|support-staff|station-manager'])->group(function () {

        // إدارة حسابات الإدارة (Admins & Staff)
        // Route::post('admins', [AdminManagementController::class, 'store']);
        // Route::get('admins', [AdminManagementController::class, 'index']);
        // Route::patch('admins/{id}/roles', [AdminManagementController::class, 'updateRoles']);
        // Route::delete('admins/{id}', [AdminManagementController::class, 'destroy']);

        // إدارة الأدوار والصلاحيات
        Route::get('permissions', [RolePermissionController::class, 'indexPermissions']);
        Route::get('roles', [RolePermissionController::class, 'indexRoles']);
        Route::post('roles', [RolePermissionController::class, 'storeRole']);
        Route::patch('roles/{id}', [RolePermissionController::class, 'updateRole']);
        Route::delete('roles/{id}', [RolePermissionController::class, 'destroyRole']);
    });

    Route::middleware('auth:sanctum')->group(function () {

        // إدارة السيارات للمستخدم (Index, Store, Show, Update, Destroy)
        Route::apiResource('vehicles', VehicleController::class);

        // راوت تخصيص سيارة كسيارة افتراضية
        Route::patch('vehicles/{vehicle}/set-default', [VehicleController::class, 'setDefault']);
    });


    // جلب كل المواقع
    Route::get('/locations', [LocationController::class, 'index']);
    // جلب موقع معين مع تفاصيله والشواحن التابعة له
    Route::get('/locations/{location}', [LocationController::class, 'show']);

    Route::get('/chargers', [ChargerController::class, 'index']);
    Route::get('/chargers/{charger}', [ChargerController::class, 'show']);



    Route::get('/connectors', [ConnectorController::class, 'index']);
    Route::get('/connectors/{connector}', [ConnectorController::class, 'show']);


    Route::get('/stations', [StationController::class, 'index']);
    Route::get('/stations/{id}', [StationController::class, 'show']);



    Route::get('/reservations/compatible-chargers', [ReservationController::class, 'getCompatibleChargers']);

    Route::post('/reservations', [ReservationController::class, 'store']);

    Route::get('/reservations', [ReservationController::class, 'index']);

    Route::post('/reservations/{id}/cancel', [ReservationController::class, 'cancel']);

    Route::post('/stripe/webhook', [StripeController::class, 'handle']);
});
