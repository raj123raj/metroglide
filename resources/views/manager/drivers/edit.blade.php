@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Edit Driver</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('manager.drivers.update', $driver) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Driver Name</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $driver->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control"
                   value="{{ old('phone', $driver->phone) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Licence Number</label>
            <input type="text" name="licence_number" class="form-control"
                   value="{{ old('licence_number', $driver->licence_number) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                @foreach(['available' => 'Available', 'on_duty' => 'On Duty', 'inactive' => 'Inactive'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $driver->status) == $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success">Update Driver</button>
        <a href="{{ route('manager.drivers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection