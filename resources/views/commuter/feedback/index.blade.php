@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Journey Feedback</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Please correct the following errors:
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h4 class="mb-3">Completed Journeys</h4>

    <div class="row">

        @forelse($bookings as $booking)

            <div class="col-md-6 mb-3">

                <div class="card shadow-sm h-100">

                    <div class="card-body">

                        <h5>
                            {{ $booking->schedule->route->origin ?? 'N/A' }}
                            to
                            {{ $booking->schedule->route->destination ?? 'N/A' }}
                        </h5>

                        <p class="mb-1">
                            Booking Reference:
                            <strong>{{ $booking->booking_reference }}</strong>
                        </p>

                        <p class="mb-3">
                            Arrival:
                            {{ $booking->schedule->arrival_at?->format('d-m-Y H:i') }}
                        </p>

                        @if($booking->feedback)
                            <span class="badge bg-success">
                                Feedback Submitted
                            </span>
                        @else
                            <form action="{{ route('commuter.feedback.store', $booking) }}"
                                  method="POST">

                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">
                                        Rating (1 to 5)
                                    </label>

                                    <select name="rating"
                                            class="form-select"
                                            required>
                                        <option value="">Select Rating</option>
                                        <option value="5">5 - Excellent</option>
                                        <option value="4">4 - Very Good</option>
                                        <option value="3">3 - Good</option>
                                        <option value="2">2 - Fair</option>
                                        <option value="1">1 - Poor</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        Comments
                                    </label>

                                    <textarea name="comments"
                                              class="form-control"
                                              rows="3"
                                              maxlength="1000"
                                              placeholder="Share your journey experience"></textarea>
                                </div>

                                <button type="submit"
                                        class="btn btn-primary">
                                    Submit Feedback
                                </button>

                            </form>
                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    No completed journeys are currently eligible for feedback.
                </div>
            </div>

        @endforelse

    </div>

    <hr class="my-4">

    <h4 class="mb-3">My Previous Feedback</h4>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>Journey</th>
                            <th>Booking Reference</th>
                            <th>Rating</th>
                            <th>Comments</th>
                            <th>Submitted On</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($feedbacks as $feedback)

                            <tr>
                                <td>
                                    {{ $feedback->booking->schedule->route->origin ?? 'N/A' }}
                                    to
                                    {{ $feedback->booking->schedule->route->destination ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $feedback->booking->booking_reference ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $feedback->rating }} / 5
                                </td>

                                <td>
                                    {{ $feedback->comments ?: 'No comments' }}
                                </td>

                                <td>
                                    {{ $feedback->created_at?->format('d-m-Y H:i') }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center">
                                    You have not submitted any feedback yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{ $feedbacks->links('pagination::bootstrap-5') }}

        </div>
    </div>

    <a href="{{ route('commuter.dashboard') }}"
       class="btn btn-secondary mt-3">
        Back to Dashboard
    </a>

</div>
@endsection
