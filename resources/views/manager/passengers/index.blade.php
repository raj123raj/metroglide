@extends('layouts.app')

@section('title', 'Passenger Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Passenger Management</h2>

    <a href="{{ route('manager.passengers.create') }}"
       class="btn btn-primary">
        Add Passenger
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search by name or email"
               value="{{ request('search') }}">

        <button class="btn btn-outline-primary">Search</button>

        <a href="{{ route('manager.passengers.index') }}"
           class="btn btn-outline-secondary">
            Clear
        </a>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered table-hover mb-0">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($passengers as $passenger)
                    <tr>
                        <td>{{ $passenger->id }}</td>
                        <td>{{ $passenger->name }}</td>
                        <td>{{ $passenger->email }}</td>
                        <td>{{ $passenger->phone ?? 'N/A' }}</td>
                        <td>
                            <a href="{{ route('manager.passengers.edit', $passenger) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('manager.passengers.destroy', $passenger) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this passenger?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            No passengers found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $passengers->links() }}
</div>

@endsection
