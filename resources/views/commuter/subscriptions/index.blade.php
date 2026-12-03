@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Available Subscription Plans</h2>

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

    <div class="row">

        @forelse($plans as $plan)
            <div class="col-md-4 mb-4">

                <div class="card shadow-sm h-100">

                    <div class="card-body">

                        <h4 class="card-title">
                            {{ $plan->name }}
                        </h4>

                        <p class="text-muted">
                            {{ $plan->description ?? 'Subscription plan for commuters.' }}
                        </p>

                        <h3 class="text-primary">
                            ₹{{ number_format($plan->price, 2) }}
                        </h3>

                        <p>
                            Duration:
                            <strong>{{ $plan->duration_days }} days</strong>
                        </p>

                        <form action="{{ route('commuter.subscriptions.subscribe', $plan) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to subscribe to this plan?')">

                            @csrf

                            <button type="submit"
                                    class="btn btn-primary w-100">
                                Subscribe Now
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    No active subscription plans are currently available.
                </div>
            </div>
        @endforelse

    </div>

    <a href="{{ route('commuter.dashboard') }}"
       class="btn btn-secondary">
        Back to Dashboard
    </a>

</div>
@endsection
