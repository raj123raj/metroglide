<?php

namespace App\Http\Controllers\Commuter;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Models\UserSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SubscriptionController extends Controller
{
    // Display available subscription plans
    public function index()
    {
        $plans = SubscriptionPlan::where('status', 'active')
            ->latest()
            ->get();

        return view('commuter.subscriptions.index', compact('plans'));
    }

    // Subscribe to a plan
    public function subscribe(Request $request, SubscriptionPlan $subscription_plan)
    {
        if ($subscription_plan->status !== 'active') {
            return back()->with('error', 'This subscription plan is currently unavailable.');
        }

        $user = Auth::user();

        return DB::transaction(function () use ($user, $subscription_plan) {

            // Prevent multiple active subscriptions
            $existingSubscription = UserSubscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->whereDate('ends_at', '>=', now()->toDateString())
                ->lockForUpdate()
                ->first();

            if ($existingSubscription) {
                return redirect()
                    ->route('commuter.subscriptions.my')
                    ->with('error', 'You already have an active subscription.');
            }

            $startDate = Carbon::today();

            $endDate = $startDate->copy()
                ->addDays($subscription_plan->duration_days);

            UserSubscription::create([
                'user_id' => $user->id,
                'subscription_plan_id' => $subscription_plan->id,
                'starts_at' => $startDate,
                'ends_at' => $endDate,
                'status' => 'active',
            ]);

            return redirect()
                ->route('commuter.subscriptions.my')
                ->with('success', 'Subscription activated successfully.');
        });
    }

    // Display commuter subscriptions
    public function mySubscriptions()
    {
        $subscriptions = UserSubscription::with('plan')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view(
            'commuter.subscriptions.my',
            compact('subscriptions')
        );
    }
}
