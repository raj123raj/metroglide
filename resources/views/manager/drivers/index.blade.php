@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Driver Management</h3>
        <a href="{{ route('manager.drivers.create') }}" class="btn btn-primary">Add Driver</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                   value="{{ request('search') }}" placeholder="Search drivers">
            <button class="btn btn-secondary">Search</button>
            <a href="{{ route('manager.drivers.index') }}" class="btn btn-outline-secondary">Clear</a>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Name</th><th>Phone</th><th>Licence Number</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($drivers as $driver)
            <tr>
                <td>{{ $driver->name }}</td>
                <td>{{ $driver->phone }}</td>
                <td>{{ $driver->licence_number }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $driver->status)) }}</td>
                <td>
                    <a href="{{ route('manager.drivers.edit', $driver) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('manager.drivers.destroy', $driver) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this driver?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">No drivers found.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $drivers->links('pagination::bootstrap-5') }}
</div>
@endsection