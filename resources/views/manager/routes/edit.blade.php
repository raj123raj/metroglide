@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Edit Transit Route</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('manager.routes.update', $route) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Route Code</label>
            <input type="text" name="route_code" class="form-control"
                   value="{{ old('route_code', $route->route_code) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Origin</label>
            <input type="text" name="origin" class="form-control"
                   value="{{ old('origin', $route->origin) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Destination</label>
            <input type="text" name="destination" class="form-control"
                   value="{{ old('destination', $route->destination) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Distance (km)</label>
            <input type="number" step="0.01" name="distance_km" class="form-control"
                   value="{{ old('distance_km', $route->distance_km) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Base Fare</label>
            <input type="number" step="0.01" min="0" name="base_fare" class="form-control"
                   value="{{ old('base_fare', $route->base_fare) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="active" @selected(old('status', $route->status) == 'active')>Active</option>
                <option value="inactive" @selected(old('status', $route->status) == 'inactive')>Inactive</option>
            </select>
        </div>

        <button class="btn btn-success">Update Route</button>
        <a href="{{ route('manager.routes.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection