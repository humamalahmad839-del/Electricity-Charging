<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Services\LocationService;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function __construct(protected LocationService $locationService) {}

    /**
     * جلب جميع المواقع الجغرافية (تُستخدم لعرضها على الخريطة في التطبيق)
     */
    public function index()
    {
        $locations = $this->locationService->getAllLocations();

        return response()->json([
            'success' => true,
            'message' => 'Locations retrieved successfully',
            'data' => $locations
        ], 200);
    }

    /**
     * جلب تفاصيل موقع معين مع الشواحن والمقابس التابعة له
     */
    public function show(Location $location)
    {
        // جلب الموقع مع أجهزة الشحن (Chargers/EVSEs) والمقابس (Connectors) التابعة له
        $location->load('chargers.connectors');

        return response()->json([
            'success' => true,
            'message' => 'Location details retrieved successfully',
            'data' => $location
        ], 200);
    }
}
