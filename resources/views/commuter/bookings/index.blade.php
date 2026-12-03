@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Available Journeys</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" class="card card-body mb-4">
        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label">Origin</label>
                <input type="text" name="origin" class="form-control"
                       value="{{ request('origin') }}" placeholder="Starting location">
            </div>

            <div class="col-md-3">
                <label class="form-label">Destination</label>
                <input type="text" name="destination" class="form-control"
                       value="{{ request('destination') }}" placeholder="Destination">
            </div>

            <div class="col-md-3">
                <label class="form-label">Travel Date</label>
                <input type="date" name="travel_date" class="form-control"
                       value="{{ request('travel_date') }}"
                       min="{{ now()->toDateString() }}">
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary me-2">Search</button>
                <a href="{{ route('commuter.bookings.index') }}"
                   class="btn btn-secondary">Clear</a>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Route</th>
                    <th>Departure</th>
                    <th>Arrival</th>
                    <th>Vehicle</th>
                    <th>Available Seats</th>
                    <th>Fare per Seat</th>
                    <th>Book Seats</th>
                </tr>
            </thead>

            <tbody>
                @forelse($schedules as $schedule)
                    <tr>
                        <td>
                            <strong>{{ $schedule->route->route_code }}</strong><br>
                            {{ $schedule->route->origin }}
                            to {{ $schedule->route->destination }}
                        </td>

                        <td>{{ $schedule->departure_at->format('d-m-Y H:i') }}</td>
                        <td>{{ $schedule->arrival_at->format('d-m-Y H:i') }}</td>
                        <td>{{ $schedule->vehicle->registration_number }}</td>
                        <td>{{ $schedule->seats_available }}</td>
                        <td>₹{{ number_format($schedule->route->base_fare, 2) }}</td>

                        <td>
                            <form action="{{ route('commuter.bookings.store', $schedule) }}"
                                  method="POST">
                                @csrf

                                <input type="number" name="seats_booked"
                                       class="form-control form-control-sm mb-2"
                                       min="1"
                                       max="{{ min(10, $schedule->seats_available) }}"
                                       value="1" required>

                                <button class="btn btn-success btn-sm">
                                    Book Now
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            No available journeys found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $schedules->links('pagination::bootstrap-5') }}
</div>
@endsection
