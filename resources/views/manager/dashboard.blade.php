@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-2">Manager Dashboard</h2>
    <p class="text-muted">Welcome to the MetroGlide Transit Management System.</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Passenger Management</h5>
                    <p>Manage commuter accounts and passenger details.</p>
                    <a href="{{ route('manager.passengers.index') }}" class="btn btn-primary btn-sm">
                        Manage Passengers
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Driver Management</h5>
                    <p>Add, update and manage transit drivers.</p>
                    <a href="{{ route('manager.drivers.index') }}" class="btn btn-primary btn-sm">
                        Manage Drivers
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Vehicle Management</h5>
                    <p>Maintain vehicle details and seating capacity.</p>
                    <a href="{{ route('manager.vehicles.index') }}" class="btn btn-primary btn-sm">
                        Manage Vehicles
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Transit Route Management</h5>
                    <p>Maintain route codes, locations, distance and fares.</p>
                    <a href="{{ route('manager.routes.index') }}" class="btn btn-primary btn-sm">
                        Manage Routes
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Schedule Management</h5>
                    <p>Assign drivers and vehicles to transit routes.</p>
                    <a href="{{ route('manager.schedules.index') }}" class="btn btn-primary btn-sm">
                        Manage Schedules
                    </a>
                </div>
            </div>
        </div>

<div class="col-md-4 mb-3">
    <div class="card shadow-sm h-100">
        <div class="card-body">
            <h5 class="card-title">Subscription Plans</h5>

            <p class="card-text">
                Create and manage commuter subscription plans.
            </p>

            <a href="{{ route('manager.subscription-plans.index') }}"
               class="btn btn-primary btn-sm">
                Manage Subscription Plans
            </a>
        </div>
    </div>
</div>   


<div class="col-md-4 mb-3">
    <div class="card shadow-sm h-100">
        <div class="card-body">
            <h5 class="card-title">Commuter Feedback</h5>

            <p class="card-text">
                View commuter ratings, comments and journey experiences.
            </p>

            <a href="{{ route('manager.feedback.index') }}"
               class="btn btn-primary btn-sm">
                View Feedback
            </a>
        </div>
    </div>
</div>

{{-- Dashboard Summary --}}
<h4 class="mb-3">System Overview</h4>

<div class="row mb-4">

    <div class="col-md-3 mb-3">
        <div class="card border-primary h-100">
            <div class="card-body">
                <h6 class="text-muted">Passengers</h6>
                <h2>{{ $dashboardStats['passengers'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card border-info h-100">
            <div class="card-body">
                <h6 class="text-muted">Drivers</h6>
                <h2>{{ $dashboardStats['drivers'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card border-success h-100">
            <div class="card-body">
                <h6 class="text-muted">Active Vehicles</h6>
                <h2>{{ $dashboardStats['vehicles'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card border-warning h-100">
            <div class="card-body">
                <h6 class="text-muted">Active Routes</h6>
                <h2>{{ $dashboardStats['routes'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="text-muted">Total Bookings</h6>
                <h2>{{ $dashboardStats['bookings'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="text-muted">Confirmed Bookings</h6>
                <h2>{{ $dashboardStats['confirmedBookings'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="text-muted">Booking Revenue</h6>
                <h2>₹{{ number_format($dashboardStats['revenue'], 2) }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="text-muted">Active Subscriptions</h6>
                <h2>{{ $dashboardStats['subscriptions'] }}</h2>
            </div>
        </div>
    </div>

</div>

<div class="mb-4">
    <a href="{{ route('manager.reports.index') }}"
       class="btn btn-primary">
        View Detailed Reports
    </a>
</div>



        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Reports</h5>
                    <p>View booking and operational reports.</p>
                    <button class="btn btn-secondary btn-sm" disabled>Coming Soon</button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection