@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>MetroGlide Reports</h2>
            <p class="text-muted">Management overview and operational summaries</p>
        </div>

        <a href="{{ route('manager.dashboard') }}"
           class="btn btn-secondary">
            Back to Dashboard
        </a>
    </div>

    {{-- Booking date filter --}}
    <div class="card mb-4">
        <div class="card-header">Filter Booking Reports</div>

        <div class="card-body">
            <form method="GET" action="{{ route('manager.reports.index') }}">
                <div class="row align-items-end">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Start Date</label>
                        <input type="date"
                               name="start_date"
                               class="form-control"
                               value="{{ request('start_date') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">End Date</label>
                        <input type="date"
                               name="end_date"
                               class="form-control"
                               value="{{ request('end_date') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <button type="submit" class="btn btn-primary">
                            Apply Filter
                        </button>

                        <a href="{{ route('manager.reports.index') }}"
                           class="btn btn-outline-secondary">
                            Clear
                        </a>
                    </div>

                </div>
            </form>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Booking summary --}}
    <h4 class="mb-3">Booking Summary</h4>

    <div class="row mb-4">

        <div class="col-md-3 mb-3">
            <div class="card text-bg-primary h-100">
                <div class="card-body">
                    <h6>Total Bookings</h6>
                    <h2>{{ $bookingStats['total'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-bg-success h-100">
                <div class="card-body">
                    <h6>Confirmed Bookings</h6>
                    <h2>{{ $bookingStats['confirmed'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-bg-danger h-100">
                <div class="card-body">
                    <h6>Cancelled Bookings</h6>
                    <h2>{{ $bookingStats['cancelled'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-bg-dark h-100">
                <div class="card-body">
                    <h6>Booking Revenue</h6>
                    <h2>₹{{ number_format($bookingStats['revenue'], 2) }}</h2>
                </div>
            </div>
        </div>

    </div>

    {{-- Passenger and subscription summary --}}
    <h4 class="mb-3">Passenger and Subscription Summary</h4>

    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="text-muted">Registered Passengers</h6>
                    <h2>{{ $passengerCount }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="text-muted">Active Subscriptions</h6>
                    <h2>{{ $activeSubscriptions }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="text-muted">Estimated Active Plan Value</h6>
                    <h2>₹{{ number_format($subscriptionPlanValue, 2) }}</h2>
                    <small class="text-muted">Not actual collected payments</small>
                </div>
            </div>
        </div>

    </div>

    {{-- Vehicle summary --}}
    <h4 class="mb-3">Vehicle Summary</h4>

    <div class="row mb-4">

        @foreach ([
            'Total Vehicles' => $vehicleStats['total'],
            'Active Vehicles' => $vehicleStats['active'],
            'Under Maintenance' => $vehicleStats['maintenance'],
            'Inactive Vehicles' => $vehicleStats['inactive']
        ] as $label => $value)

            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h6 class="text-muted">{{ $label }}</h6>
                        <h2>{{ $value }}</h2>
                    </div>
                </div>
            </div>

        @endforeach

    </div>

    {{-- Route summary --}}
    <h4 class="mb-3">Route Summary</h4>

    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Routes</h6>
                    <h2>{{ $routeStats['total'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="text-muted">Active Routes</h6>
                    <h2>{{ $routeStats['active'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="text-muted">Inactive Routes</h6>
                    <h2>{{ $routeStats['inactive'] }}</h2>
                </div>
            </div>
        </div>

    </div>

    {{-- Recent bookings --}}
    <h4 class="mb-3">Recent Bookings</h4>

    <div class="card mb-4">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>Reference</th>
                        <th>Passenger</th>
                        <th>Journey</th>
                        <th>Seats</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Booking Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentBookings as $booking)
                        <tr>
                            <td>{{ $booking->booking_reference }}</td>

                            <td>{{ $booking->user->name ?? 'N/A' }}</td>

                            <td>
                                {{ $booking->schedule->route->origin ?? 'N/A' }}
                                to
                                {{ $booking->schedule->route->destination ?? 'N/A' }}
                            </td>

                            <td>{{ $booking->seats_booked }}</td>

                            <td>₹{{ number_format($booking->total_amount, 2) }}</td>

                            <td>
                                <span class="badge
                                    {{ $booking->status === 'confirmed'
                                        ? 'bg-success'
                                        : 'bg-danger' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>

                            <td>{{ $booking->created_at->format('d-m-Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                No bookings found for the selected period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
