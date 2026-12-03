<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Connector;
use Illuminate\Http\Request;

class ConnectorController extends Controller
{
    public function index(Request $request)
    {
        $query = Connector::with('charger.location');

        if ($request->has('charger_id')) {
            $query->where('charger_id', $request->charger_id);
        }

        $connectors = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Connectors retrieved successfully',
            'data' => $connectors
        ], 200);
    }

    /**
     * عرض تفاصيل وحالة مقبس معين ليقوم السائق ببدء جلسة الشحن عنده
     */
    public function show(Connector $connector)
    {
        $connector->load('charger.location');

        return response()->json([
            'success' => true,
            'message' => 'Connector status retrieved successfully',
            'data' => $connector
        ], 200);
    }
}
