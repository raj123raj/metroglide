@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Add Driver</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('manager.drivers.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Driver Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Licence Number</label>
            <input type="text" name="licence_number" class="form-control"
                   value="{{ old('licence_number') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="available">Available</option>
                <option value="on_duty">On Duty</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>

        <button class="btn btn-success">Save Driver</button>
        <a href="{{ route('manager.drivers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection