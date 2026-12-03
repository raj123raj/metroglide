@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">My Bookings</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Booking Reference</th>
                    <th>Journey</th>
                    <th>Departure</th>
                    <th>Seats</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td>{{ $booking->booking_reference }}</td>

                        <td>
                            {{ $booking->schedule->route->origin ?? 'N/A' }}
                            to
                            {{ $booking->schedule->route->destination ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $booking->schedule->departure_at?->format('d-m-Y H:i') }}
                        </td>

                        <td>{{ $booking->seats_booked }}</td>

                        <td>₹{{ number_format($booking->total_amount, 2) }}</td>

                        <td>{{ ucfirst($booking->status) }}</td>

                        <td>
                            @if(
                                $booking->status === 'confirmed' &&
                                $booking->schedule->departure_at > now()
                            )
                                <form action="{{ route('commuter.bookings.cancel', $booking) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                    @csrf
                                    @method('PATCH')

                                    <button class="btn btn-danger btn-sm">
                                        Cancel
                                    </button>
                                </form>
                            @else
                                <span class="text-muted">No action</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            You have not made any bookings yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $bookings->links('pagination::bootstrap-5') }}

    <a href="{{ route('commuter.bookings.index') }}" class="btn btn-primary mt-3">
        Find Journeys
    </a>
</div>
@endsection
