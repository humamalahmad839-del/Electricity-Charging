<?php

namespace App\Http\Controllers\Web\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StationRequest;
use App\Models\Location;
use App\Models\Station;
use App\services\StationService;
use Illuminate\Http\Request;

class StationController extends Controller
{
    public function __construct(protected StationService $stationService) {}

    public function index()
    {
        $stations = $this->stationService->getAllStations();
        return view('content.admin.stations.index', compact('stations'));
    }

    public function create()
    {
        $locations = Location::where('status', 'active')->get();
        return view('content.admin.stations.create', compact('locations'));
    }

    public function store(StationRequest $request)
    {
        $this->stationService->createStation($request->validated());

        return redirect()->route('admin.stations.index')
            ->with('success', 'Charging station created successfully.');
    }

    public function edit(Station $station)
    {
        $locations = Location::all();
        return view('content.admin.stations.edit', compact('station', 'locations'));
    }

    public function update(StationRequest $request, Station $station)
    {
        $this->stationService->updateStation($station, $request->validated());

        return redirect()->route('admin.stations.index')
            ->with('success', 'Charging station updated successfully.');
    }

    public function destroy(Station $station)
    {
        $this->stationService->deleteStation($station);

        return redirect()->route('admin.stations.index')
            ->with('success', 'Charging station deleted successfully.');
    }
}
