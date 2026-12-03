@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Edit Vehicle</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('manager.vehicles.update', $vehicle) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Registration Number</label>
            <input type="text" name="registration_number" class="form-control"
                   value="{{ old('registration_number', $vehicle->registration_number) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Vehicle Type</label>
            <input type="text" name="vehicle_type" class="form-control"
                   value="{{ old('vehicle_type', $vehicle->vehicle_type) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Seating Capacity</label>
            <input type="number" name="capacity" class="form-control"
                   value="{{ old('capacity', $vehicle->capacity) }}" min="1" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                @foreach(['active' => 'Active', 'maintenance' => 'Maintenance', 'inactive' => 'Inactive'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $vehicle->status) == $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success">Update Vehicle</button>
        <a href="{{ route('manager.vehicles.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection