<?php

namespace App\Http\Controllers\Web\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateVehicleRequest;
use App\Models\Vehicle;
use App\Services\VehicleService;
use Illuminate\Http\Request;

class AdminVehicleController extends Controller
{
    public function __construct(protected VehicleService $vehicleService) {}

    public function index(Request $request)
    {
        $query = Vehicle::with('user:id,full_name,email');

        // البحث حسب اسم/إيميل المستخدم أو موديل السيارة
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('model', 'like', "%{$search}%")
                    ->orWhere('manufacturer', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('email', 'like', "%{$search}%")
                            ->orWhere('full_name', 'like', "%{$search}%");
                    });
            });
        }

        // الفلترة حسب نوع المقبس
        if ($request->filled('connector_type')) {
            $query->where('connector_type', $request->connector_type);
        }

        $vehicles = $query->latest()->paginate(15)->withQueryString();

        return view('content.admin.vehicles.index', compact('vehicles'));
    }

    public function show(Vehicle $vehicle)
    {
        //$vehicle->load(['user', 'chargingSessions' => fn($q) => $q->latest()->take(5)]);
        return view('content.admin.vehicles.show', compact('vehicle'));
    }

    public function update(UpdateVehicleRequest $request, Vehicle $vehicle)
    {
        $this->vehicleService->updateVehicle($vehicle, $request->validated());

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Vehicle updated successfully by Admin.');
    }
    
    public function edit(Vehicle $vehicle)
    {
        return view('content.admin.vehicles.edit', compact('vehicle'));
    }

    public function destroy(Vehicle $vehicle)
    {
        try {
            $this->vehicleService->deleteVehicle($vehicle);
            return redirect()->route('admin.vehicles.index')
                ->with('success', 'Vehicle deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
