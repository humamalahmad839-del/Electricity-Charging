<?php

namespace App\Http\Controllers\Web\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChargerRequest;
use App\Models\Charger;
use App\Models\Location;
use App\Models\Station;
use App\Services\ChargerService;
use Illuminate\Http\Request;

class ChargerController extends Controller
{
    public function __construct(protected ChargerService $chargerService) {}

    public function index()
    {
        $chargers = $this->chargerService->getAllChargers();
        return view('content.admin.chargers.index', compact('chargers'));
    }

    public function create()
    {
        $stations = Station::all(); // لجلب المواقع لربط الشاحن بها في النموذج
        return view('content.admin.chargers.create', compact('stations'));
    }

    public function store(ChargerRequest $request)
    {
        $this->chargerService->createCharger($request->validated());

        return redirect()->route('admin.chargers.index')
            ->with('success', 'Charger created successfully.');
    }

    public function edit(Charger $charger)
    {
        $stations = Station::all();
        return view('content.admin.chargers.edit', compact('charger', 'stations'));
    }

    public function update(ChargerRequest $request, Charger $charger)
    {
        $this->chargerService->updateCharger($charger, $request->validated());

        return redirect()->route('admin.chargers.index')
            ->with('success', 'Charger updated successfully.');
    }

    public function destroy(Charger $charger)
    {
        $this->chargerService->deleteCharger($charger);

        return redirect()->route('admin.chargers.index')
            ->with('success', 'Charger deleted successfully.');
    }
}
