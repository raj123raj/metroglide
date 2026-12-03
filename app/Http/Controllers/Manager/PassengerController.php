<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PassengerController extends Controller
{
    public function index(Request $request)
    {
        $passengers = User::where('role', 'commuter')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('manager.passengers.index', compact('passengers'));
    }

    public function create()
    {
        return view('manager.passengers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $validated['role'] = 'commuter';
        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('manager.passengers.index')
            ->with('success', 'Passenger added successfully.');
    }

    public function edit(User $passenger)
    {
        abort_unless($passenger->role === 'commuter', 404);

        return view('manager.passengers.edit', compact('passenger'));
    }

    public function update(Request $request, User $passenger)
    {
        abort_unless($passenger->role === 'commuter', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($passenger->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $passenger->update($validated);

        return redirect()->route('manager.passengers.index')
            ->with('success', 'Passenger updated successfully.');
    }

    public function destroy(User $passenger)
    {
        abort_unless($passenger->role === 'commuter', 404);

        if ($passenger->bookings()->exists()) {
            return back()->withErrors([
                'delete' => 'This passenger has bookings and cannot be deleted.',
            ]);
        }

        $passenger->delete();

        return redirect()->route('manager.passengers.index')
            ->with('success', 'Passenger deleted successfully.');
    }
}
