@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Edit Schedule</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('manager.schedules.update', $schedule) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Transit Route</label>
            <select name="transit_route_id" class="form-select" required>
                @foreach($routes as $route)
                    <option value="{{ $route->id }}"
                        @selected(old('transit_route_id', $schedule->transit_route_id) == $route->id)>
                        {{ $route->route_code }} - {{ $route->origin }} to {{ $route->destination }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Vehicle</label>
            <select name="vehicle_id" class="form-select" required>
                @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}"
                        @selected(old('vehicle_id', $schedule->vehicle_id) == $vehicle->id)>
                        {{ $vehicle->registration_number }} - {{ $vehicle->vehicle_type }}
                        ({{ $vehicle->capacity }} seats)
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Driver</label>
            <select name="driver_id" class="form-select" required>
                @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}"
                        @selected(old('driver_id', $schedule->driver_id) == $driver->id)>
                        {{ $driver->name }} - {{ $driver->licence_number }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Departure Date and Time</label>
            <input type="datetime-local" name="departure_at" class="form-control"
                   value="{{ old('departure_at', $schedule->departure_at?->format('Y-m-d\TH:i')) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Arrival Date and Time</label>
            <input type="datetime-local" name="arrival_at" class="form-control"
                   value="{{ old('arrival_at', $schedule->arrival_at?->format('Y-m-d\TH:i')) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                @foreach(['scheduled' => 'Scheduled', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $schedule->status) == $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="alert alert-info">
            Current capacity: {{ $schedule->seat_capacity }} seats.
            Available seats: {{ $schedule->seats_available }}.
        </div>

        <button class="btn btn-success">Update Schedule</button>
        <a href="{{ route('manager.schedules.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection