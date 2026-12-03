<?php

namespace App\Services;

use App\Models\Location;

class LocationService
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    public function getAllLocations()
    {
        return Location::with('stations')->latest()->get();
    }

    /**
     * إنشاء موقع جغرافي جديد
     */
    public function createLocation(array $data): Location
    {
        return Location::create($data);
    }

    /**
     * تحديث بيانات موقع موجود
     */
    public function updateLocation(Location $location, array $data): Location
    {
        $location->update($data);
        return $location->fresh();
    }

    /**
     * حذف الموقع
     */
    public function deleteLocation(Location $location): bool
    {
        return $location->delete();
    }
}
