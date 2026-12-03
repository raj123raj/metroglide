@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Schedule Management</h3>
        <a href="{{ route('manager.schedules.create') }}" class="btn btn-primary">Add Schedule</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Route</th><th>Vehicle</th><th>Driver</th>
                    <th>Departure</th><th>Arrival</th>
                    <th>Capacity</th><th>Seats Available</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($schedules as $schedule)
                <tr>
                    <td>
                        {{ $schedule->route->route_code ?? 'N/A' }}<br>
                        <small>{{ $schedule->route->origin ?? '' }} -
                            {{ $schedule->route->destination ?? '' }}</small>
                    </td>
                    <td>{{ $schedule->vehicle->registration_number ?? 'N/A' }}</td>
                    <td>{{ $schedule->driver->name ?? 'N/A' }}</td>
                    <td>{{ $schedule->departure_at?->format('d-m-Y H:i') }}</td>
                    <td>{{ $schedule->arrival_at?->format('d-m-Y H:i') }}</td>
                    <td>{{ $schedule->seat_capacity }}</td>
                    <td>{{ $schedule->seats_available }}</td>
                    <td>{{ ucfirst($schedule->status) }}</td>
                    <td>
                        <a href="{{ route('manager.schedules.edit', $schedule) }}"
                           class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('manager.schedules.destroy', $schedule) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this schedule?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center">No schedules found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $schedules->links('pagination::bootstrap-5') }}
</div>
@endsection