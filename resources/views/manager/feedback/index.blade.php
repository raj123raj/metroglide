@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Commuter Feedback Management</h2>

    <form method="GET"
          action="{{ route('manager.feedback.index') }}"
          class="row g-2 mb-4">

        <div class="col-md-5">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search commuter name"
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="rating" class="form-select">
                <option value="">All Ratings</option>

                @foreach(range(1, 5) as $rating)
                    <option value="{{ $rating }}"
                        {{ request('rating') == $rating ? 'selected' : '' }}>
                        {{ $rating }} / 5
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-4">
            <button type="submit" class="btn btn-primary">
                Filter
            </button>

            <a href="{{ route('manager.feedback.index') }}"
               class="btn btn-secondary">
                Reset
            </a>
        </div>

    </form>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>Commuter</th>
                            <th>Booking Reference</th>
                            <th>Journey</th>
                            <th>Rating</th>
                            <th>Comments</th>
                            <th>Submitted On</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($feedbacks as $feedback)

                            <tr>

                                <td>
                                    {{ $feedback->user->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $feedback->booking->booking_reference ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $feedback->booking->schedule->route->origin ?? 'N/A' }}
                                    to
                                    {{ $feedback->booking->schedule->route->destination ?? 'N/A' }}
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $feedback->rating }} / 5
                                    </span>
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
                                <td colspan="6" class="text-center">
                                    No feedback records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{ $feedbacks->links('pagination::bootstrap-5') }}

        </div>
    </div>

</div>
@endsection
