@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Transit Route Management</h3>
        <a href="{{ route('manager.routes.create') }}" class="btn btn-primary">Add Route</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                   value="{{ request('search') }}" placeholder="Search route code or locations">
            <button class="btn btn-secondary">Search</button>
            <a href="{{ route('manager.routes.index') }}" class="btn btn-outline-secondary">Clear</a>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Route Code</th><th>Origin</th><th>Destination</th>
                <th>Distance (km)</th><th>Base Fare</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($routes as $route)
            <tr>
                <td>{{ $route->route_code }}</td>
                <td>{{ $route->origin }}</td>
                <td>{{ $route->destination }}</td>
                <td>{{ $route->distance_km ?? 'N/A' }}</td>
                <td>{{ number_format($route->base_fare, 2) }}</td>
                <td>{{ ucfirst($route->status) }}</td>
                <td>
                    <a href="{{ route('manager.routes.edit', $route) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('manager.routes.destroy', $route) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this route?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">No routes found.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $routes->links('pagination::bootstrap-5') }}
</div>
@endsection