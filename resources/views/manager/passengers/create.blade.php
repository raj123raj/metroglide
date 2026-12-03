@extends('layouts.app')

@section('title', 'Add Passenger')

@section('content')

<h2 class="mb-4">Add Passenger</h2>

<div class="card shadow-sm">
    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('manager.passengers.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Passenger Name</label>
                <input type="text" name="name"
                       class="form-control"
                       value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email"
                       class="form-control"
                       value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone"
                       class="form-control"
                       value="{{ old('phone') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                       class="form-control" required minlength="8">
            </div>

            <button type="submit" class="btn btn-primary">
                Save Passenger
            </button>

            <a href="{{ route('manager.passengers.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>
        </form>

    </div>
</div>

@endsection
