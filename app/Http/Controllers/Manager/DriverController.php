<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DriverController extends Controller
{
    public function index(Request $request)
    {
        $drivers = Driver::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('licence_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('manager.drivers.index', compact('drivers'));
    }

    public function create()
    {
        return view('manager.drivers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'unique:drivers,phone'],
            'licence_number' => ['required', 'string', 'max:100', 'unique:drivers,licence_number'],
            'status' => ['required', Rule::in(['available', 'on_duty', 'inactive'])],
        ]);

        Driver::create($data);

        return redirect()->route('manager.drivers.index')
            ->with('success', 'Driver added successfully.');
    }

    public function edit(Driver $driver)
    {
        return view('manager.drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required', 'string', 'max:20',
                Rule::unique('drivers', 'phone')->ignore($driver->id),
            ],
            'licence_number' => [
                'required', 'string', 'max:100',
                Rule::unique('drivers', 'licence_number')->ignore($driver->id),
            ],
            'status' => ['required', Rule::in(['available', 'on_duty', 'inactive'])],
        ]);

        $driver->update($data);

        return redirect()->route('manager.drivers.index')
            ->with('success', 'Driver updated successfully.');
    }

    public function destroy(Driver $driver)
    {
        if ($driver->schedules()->exists()) {
            return back()->withErrors([
                'delete' => 'This driver is assigned to schedules and cannot be deleted.',
            ]);
        }

        $driver->delete();

        return redirect()->route('manager.drivers.index')
            ->with('success', 'Driver deleted successfully.');
    }
}
