<?php

namespace App\Http\Controllers\Web\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LocationRequest;
use App\Models\Location;
use App\Services\LocationService;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function __construct(protected LocationService $locationService) {}

    public function index()
    {
        $locations = $this->locationService->getAllLocations();
        return view('content.admin.locations.index', compact('locations'));
    }
    public function create()
    {
        return view('content.admin.locations.create');
    }

    public function store(LocationRequest $request)
    {
        $this->locationService->createLocation($request->validated());

        return redirect()->route('admin.locations.index')
            ->with('success', 'Location created successfully.');
    }

    public function edit(Location $location)
    {
        return view('content.admin.locations.edit', compact('location'));
    }

    public function update(LocationRequest $request, Location $location)
    {
        $this->locationService->updateLocation($location, $request->validated());

        return redirect()->route('admin.locations.index')
            ->with('success', 'Location updated successfully.');
    }

    public function destroy(Location $location)
    {
        $this->locationService->deleteLocation($location);

        return redirect()->route('admin.locations.index')
            ->with('success', 'Location deleted successfully.');
    }
}
