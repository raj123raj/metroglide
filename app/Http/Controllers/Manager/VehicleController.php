<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $vehicles = Vehicle::query()
            ->when($request->search, function ($query, $search) {
                $query->where('registration_number', 'like', "%{$search}%")
                    ->orWhere('vehicle_type', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('manager.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('manager.vehicles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'registration_number' => ['required', 'string', 'max:50', 'unique:vehicles,registration_number'],
            'vehicle_type' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['active', 'maintenance', 'inactive'])],
        ]);

        Vehicle::create($data);

        return redirect()->route('manager.vehicles.index')
            ->with('success', 'Vehicle added successfully.');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('manager.vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'registration_number' => [
                'required', 'string', 'max:50',
                Rule::unique('vehicles', 'registration_number')->ignore($vehicle->id),
            ],
            'vehicle_type' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['active', 'maintenance', 'inactive'])],
        ]);

        if ($vehicle->schedules()->exists() &&
            $data['capacity'] < $vehicle->schedules()->max('seat_capacity')) {
            return back()->withErrors([
                'capacity' => 'Capacity cannot be lower than an existing schedule capacity.',
            ])->withInput();
        }

        $vehicle->update($data);

        return redirect()->route('manager.vehicles.index')
            ->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle)
    {
        if ($vehicle->schedules()->exists()) {
            return back()->withErrors([
                'delete' => 'This vehicle is assigned to schedules and cannot be deleted.',
            ]);
        }

        $vehicle->delete();

        return redirect()->route('manager.vehicles.index')
            ->with('success', 'Vehicle deleted successfully.');
    }
}
