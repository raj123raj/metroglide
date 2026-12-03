@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Vehicle Management</h3>
        <a href="{{ route('manager.vehicles.create') }}" class="btn btn-primary">Add Vehicle</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                   value="{{ request('search') }}" placeholder="Search vehicles">
            <button class="btn btn-secondary">Search</button>
            <a href="{{ route('manager.vehicles.index') }}" class="btn btn-outline-secondary">Clear</a>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Registration Number</th><th>Vehicle Type</th>
                <th>Capacity</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($vehicles as $vehicle)
            <tr>
                <td>{{ $vehicle->registration_number }}</td>
                <td>{{ $vehicle->vehicle_type }}</td>
                <td>{{ $vehicle->capacity }}</td>
                <td>{{ ucfirst($vehicle->status) }}</td>
                <td>
                    <a href="{{ route('manager.vehicles.edit', $vehicle) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('manager.vehicles.destroy', $vehicle) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this vehicle?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">No vehicles found.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $vehicles->links('pagination::bootstrap-5') }}
</div>
@endsection