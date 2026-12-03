<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use App\Http\Resources\VehicleResource;
use App\Models\Vehicle;
use App\Services\VehicleService;
use Illuminate\Http\Request;

class VehicleController extends Controller {
    public function __construct(protected VehicleService $vehicleService) {}

    public function index()
    {
        $vehicles = $this->vehicleService->getUserVehicles(auth()->user());

        return response()->json([
            'success' => true,
            'message' => 'Vehicles retrieved successfully.',
            'data'    => VehicleResource::collection($vehicles),
        ]);
    }

    public function store(StoreVehicleRequest $request)
    {
        $vehicle = $this->vehicleService->createVehicle(auth()->user(), $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Vehicle added successfully.',
            'data'    => new VehicleResource($vehicle),
        ], 201);
    }

    public function show(Vehicle $vehicle)
    {
        if ($vehicle->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access to vehicle.'], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Vehicle details retrieved.',
            'data'    => new VehicleResource($vehicle),
        ]);
    }

    public function update(UpdateVehicleRequest $request, Vehicle $vehicle)
    {
        if ($vehicle->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access to vehicle.'], 403);
        }

        $updatedVehicle = $this->vehicleService->updateVehicle($vehicle, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Vehicle updated successfully.',
            'data'    => new VehicleResource($updatedVehicle),
        ]);
    }

    public function setDefault(Vehicle $vehicle)
    {
        if ($vehicle->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access to vehicle.'], 403);
        }

        $updatedVehicle = $this->vehicleService->setDefaultVehicle($vehicle);

        return response()->json([
            'success' => true,
            'message' => 'Vehicle set as default successfully.',
            'data'    => new VehicleResource($updatedVehicle),
        ]);
    }

    public function destroy(Vehicle $vehicle)
    {
        if ($vehicle->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access to vehicle.'], 403);
        }

        try {
            $this->vehicleService->deleteVehicle($vehicle);
            return response()->json([
                'success' => true,
                'message' => 'Vehicle deleted successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
