<?php

namespace App\Services;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Exception;

class VehicleService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function getUserVehicles(User $user)
    {
        return $user->vehicles()->latest()->get();
    }

    /**
     * إضافة سيارة جديدة للمستخدم.
     */
    public function createVehicle(User $user, array $data): Vehicle
    {
        return DB::transaction(function () use ($user, $data) {
            // إذا كانت هذه أول سيارة للمستخدم، نجعلها افتراضية تلقائياً
            if ($user->vehicles()->count() === 0) {
                $data['is_default'] = true;
            }

            // إذا تم تحديد السيارة كافتراضية، نلغي الافتراضية عن بقية السيارات
            if (!empty($data['is_default']) && $data['is_default']) {
                $this->resetDefaultVehicles($user);
            }

            return $user->vehicles()->create($data);
        });
    }

    /**
     * تحديث بيانات سيارة.
     */
    public function updateVehicle(Vehicle $vehicle, array $data): Vehicle
    {
        return DB::transaction(function () use ($vehicle, $data) {
            if (!empty($data['is_default']) && $data['is_default']) {
                $this->resetDefaultVehicles($vehicle->user);
            }

            $vehicle->update($data);
            return $vehicle->refresh();
        });
    }

    /**
     * تعيين سيارة محددة كسيارة افتراضية للمستخدم.
     */
    public function setDefaultVehicle(Vehicle $vehicle): Vehicle
    {
        return DB::transaction(function () use ($vehicle) {
            $this->resetDefaultVehicles($vehicle->user);
            $vehicle->update(['is_default' => true]);
            return $vehicle;
        });
    }

    /**
     * حذف سيارة بعد التحقق من عدم وجود قيود عليها.
     */
    public function deleteVehicle(Vehicle $vehicle): bool
    {
        // التحقق من عدم وجود جلسات شحن نشطة مرتبطة بالسيارة
        if ($vehicle->chargingSessions()->whereIn('status', ['pending', 'active'])->exists()) {
            throw new Exception('Cannot delete vehicle while it has an active charging session.');
        }

        return $vehicle->delete();
    }

    /**
     * إلغاء تحديد الخيار الافتراضي لجميع سيارات المستخدم.
     */
    private function resetDefaultVehicles(User $user): void
    {
        $user->vehicles()->where('is_default', true)->update(['is_default' => false]);
    }
}
