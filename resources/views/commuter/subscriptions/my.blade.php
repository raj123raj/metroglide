@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">My Subscriptions</h2>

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

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>Plan</th>
                            <th>Price</th>
                            <th>Start Date</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($subscriptions as $subscription)
                            <tr>

                                <td>
                                    {{ $subscription->plan->name ?? 'N/A' }}
                                </td>

                                <td>
                                    ₹{{ number_format($subscription->plan->price ?? 0, 2) }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($subscription->starts_at)->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($subscription->ends_at)->format('d-m-Y') }}
                                </td>

                                <td>
                                    @if($subscription->status === 'active' &&
                                        \Carbon\Carbon::parse($subscription->ends_at)->endOfDay()->gte(now()))

                                        <span class="badge bg-success">
                                            Active
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            Expired
                                        </span>

                                    @endif
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    You have not subscribed to any plans yet.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{ $subscriptions->links('pagination::bootstrap-5') }}

        </div>
    </div>

    <a href="{{ route('commuter.subscriptions.index') }}"
       class="btn btn-primary mt-3">
        Browse Subscription Plans
    </a>

    <a href="{{ route('commuter.dashboard') }}"
       class="btn btn-secondary mt-3">
        Back to Dashboard
    </a>

</div>
@endsection
