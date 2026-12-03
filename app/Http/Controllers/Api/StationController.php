<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\services\StationService;
use Illuminate\Http\Request;

class StationController extends Controller
{
    public function __construct(protected StationService $stationService) {}

    /**
     * عرض جميع المحطات المتاحة للسائقين مع تفاصيل الموقع والشواحن والمقابس
     */
    public function index()
    {
        $stations = $this->stationService->getActiveStationsForDriver();

        return response()->json([
            'success' => true,
            'message' => 'Available stations retrieved successfully.',
            'data' => $stations
        ], 200);
    }

    /**
     * عرض تفاصيل محطة محددة للسائق
     */
    public function show(int $id)
    {
        $station = $this->stationService->getStationDetailsForDriver($id);

        if (!$station) {
            return response()->json([
                'success' => false,
                'message' => 'Station not found or unavailable.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Station details retrieved successfully.',
            'data' => $station
        ], 200);
    }
}
