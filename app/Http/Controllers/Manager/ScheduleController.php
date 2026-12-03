<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Schedule;
use App\Models\TransitRoute;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with(['route', 'vehicle', 'driver'])
            ->latest('departure_at')
            ->paginate(10);

        return view('manager.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $routes = TransitRoute::where('status', 'active')->get();
        $vehicles = Vehicle::where('status', 'active')->get();
        $drivers = Driver::where('status', 'available')->get();

        return view('manager.schedules.create', compact(
            'routes', 'vehicles', 'drivers'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'transit_route_id' => ['required', 'exists:transit_routes,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'driver_id' => ['required', 'exists:drivers,id'],
            'departure_at' => ['required', 'date', 'after:now'],
            'arrival_at' => ['nullable', 'date', 'after:departure_at'],
            'status' => ['required', Rule::in(['scheduled', 'completed', 'cancelled'])],
        ]);

        $vehicle = Vehicle::findOrFail($data['vehicle_id']);

        if ($vehicle->status !== 'active') {
            return back()->withErrors([
                'vehicle_id' => 'The selected vehicle is not active.',
            ])->withInput();
        }

        $driver = Driver::findOrFail($data['driver_id']);

        if ($driver->status !== 'available') {
            return back()->withErrors([
                'driver_id' => 'The selected driver is not available.',
            ])->withInput();
        }

        $data['seat_capacity'] = $vehicle->capacity;
        $data['seats_available'] = $vehicle->capacity;

        Schedule::create($data);

        return redirect()->route('manager.schedules.index')
            ->with('success', 'Schedule created successfully.');
    }

    public function edit(Schedule $schedule)
    {
        $routes = TransitRoute::all();
        $vehicles = Vehicle::all();
        $drivers = Driver::all();

        return view('manager.schedules.edit', compact(
            'schedule', 'routes', 'vehicles', 'drivers'
        ));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $data = $request->validate([
            'transit_route_id' => ['required', 'exists:transit_routes,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'driver_id' => ['required', 'exists:drivers,id'],
            'departure_at' => ['required', 'date'],
            'arrival_at' => ['nullable', 'date', 'after:departure_at'],
            'status' => ['required', Rule::in(['scheduled', 'completed', 'cancelled'])],
        ]);

        $vehicle = Vehicle::findOrFail($data['vehicle_id']);
        $driver = Driver::findOrFail($data['driver_id']);

        if ($vehicle->status !== 'active') {
            return back()->withErrors([
                'vehicle_id' => 'The selected vehicle is not active.',
            ])->withInput();
        }

        if ($driver->status !== 'available') {
            return back()->withErrors([
                'driver_id' => 'The selected driver is not available.',
            ])->withInput();
        }

        $bookedSeats = $schedule->seat_capacity - $schedule->seats_available;

        if ($vehicle->capacity < $bookedSeats) {
            return back()->withErrors([
                'vehicle_id' => 'The selected vehicle does not have enough capacity for existing bookings.',
            ])->withInput();
        }

        $data['seat_capacity'] = $vehicle->capacity;
        $data['seats_available'] = $vehicle->capacity - $bookedSeats;

        $schedule->update($data);

        return redirect()->route('manager.schedules.index')
            ->with('success', 'Schedule updated successfully.');
    }

    public function destroy(Schedule $schedule)
    {
        if ($schedule->bookings()->exists()) {
            return back()->withErrors([
                'delete' => 'This schedule has bookings and cannot be deleted.',
            ]);
        }

        $schedule->delete();

        return redirect()->route('manager.schedules.index')
            ->with('success', 'Schedule deleted successfully.');
    }
}
