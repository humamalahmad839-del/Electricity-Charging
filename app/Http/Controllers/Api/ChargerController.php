<?php

namespace App\Http\Controllers\APi;

use App\Http\Controllers\Controller;
use App\Models\Charger;
use Illuminate\Http\Request;

class ChargerController extends Controller
{
    public function index(Request $request)
    {
        $query = Charger::with(['stations', 'connectors']);

        if ($request->has('station_id')) {
            $query->where('station_id', $request->location_id);
        }

        $chargers = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Chargers retrieved successfully',
            'data' => $chargers
        ], 200);
    }

    /**
     * عرض تفاصيل شاحن معين مع المقابس التابعة له لتتمكن من اختيار الفيشة المناسبة
     */
    public function show(Charger $charger)
    {
        $charger->load(['station', 'connectors']);

        return response()->json([
            'success' => true,
            'message' => 'Charger details retrieved successfully',
            'data' => $charger
        ], 200);
    }
}
