<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\TransitRoute;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransitRouteController extends Controller
{
    public function index(Request $request)
    {
        $routes = TransitRoute::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('route_code', 'like', "%{$search}%")
                      ->orWhere('origin', 'like', "%{$search}%")
                      ->orWhere('destination', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('manager.routes.index', compact('routes'));
    }

    public function create()
    {
        return view('manager.routes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'route_code' => ['required', 'string', 'max:50', 'unique:transit_routes,route_code'],
            'origin' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255', 'different:origin'],
            'distance_km' => ['nullable', 'numeric', 'min:0'],
            'base_fare' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        TransitRoute::create($data);

        return redirect()->route('manager.routes.index')
            ->with('success', 'Transit route added successfully.');
    }

    public function edit(TransitRoute $route)
    {
        return view('manager.routes.edit', compact('route'));
    }

    public function update(Request $request, TransitRoute $route)
    {
        $data = $request->validate([
            'route_code' => [
                'required', 'string', 'max:50',
                Rule::unique('transit_routes', 'route_code')->ignore($route->id),
            ],
            'origin' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255', 'different:origin'],
            'distance_km' => ['nullable', 'numeric', 'min:0'],
            'base_fare' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $route->update($data);

        return redirect()->route('manager.routes.index')
            ->with('success', 'Transit route updated successfully.');
    }

    public function destroy(TransitRoute $route)
    {
        if ($route->schedules()->exists()) {
            return back()->withErrors([
                'delete' => 'This route has schedules and cannot be deleted.',
            ]);
        }

        $route->delete();

        return redirect()->route('manager.routes.index')
            ->with('success', 'Transit route deleted successfully.');
    }
}
