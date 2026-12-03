@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Commuter Dashboard</h2>

    <p class="text-muted">
        Welcome to MetroGlide. Search journeys and manage your bookings.
    </p>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Book a Journey</h5>
                    <p>Search available transit routes and book your seats.</p>
                    <a href="{{ route('commuter.bookings.index') }}"
                       class="btn btn-primary btn-sm">
                        Find Journeys
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>My Bookings</h5>
                    <p>View your booking references and journey details.</p>
                    <a href="{{ route('commuter.bookings.my') }}"
                       class="btn btn-primary btn-sm">
                        View Bookings
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
    <div class="card shadow-sm h-100">
        <div class="card-body">
            <h5 class="card-title">Subscription Plans</h5>

            <p class="card-text">
                Explore available commuter subscription plans.
            </p>

            <a href="{{ route('commuter.subscriptions.index') }}"
               class="btn btn-primary btn-sm">
                View Plans
            </a>
        </div>
    </div>
</div>

<div class="col-md-4 mb-3">
    <div class="card shadow-sm h-100">
        <div class="card-body">
            <h5 class="card-title">My Subscriptions</h5>

            <p class="card-text">
                View your current and previous subscriptions.
            </p>

            <a href="{{ route('commuter.subscriptions.my') }}"
               class="btn btn-success btn-sm">
                View My Subscriptions
            </a>
        </div>
    </div>
</div>


<div class="col-md-4 mb-3">
    <div class="card shadow-sm h-100">
        <div class="card-body">
            <h5 class="card-title">Journey Feedback</h5>

            <p class="card-text">
                Rate your completed journeys and share your experience.
            </p>

            <a href="{{ route('commuter.feedback.index') }}"
               class="btn btn-primary btn-sm">
                Submit Feedback
            </a>
        </div>
    </div>
</div>


        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Subscriptions</h5>
                    <p>Manage your travel subscription plans.</p>
                    <button class="btn btn-secondary btn-sm" disabled>
                        Coming Soon
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Feedback</h5>
                    <p>Share feedback about completed journeys.</p>
                    <button class="btn btn-secondary btn-sm" disabled>
                        Coming Soon
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection