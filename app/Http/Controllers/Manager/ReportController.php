<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\TransitRoute;
use App\Models\UserSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        // Booking report date filters
        $bookingQuery = Booking::query();

        if ($request->filled('start_date')) {
            $bookingQuery->whereDate(
                'created_at',
                '>=',
                $request->start_date
            );
        }

        if ($request->filled('end_date')) {
            $bookingQuery->whereDate(
                'created_at',
                '<=',
                $request->end_date
            );
        }

        $bookingStats = [
            'total' => (clone $bookingQuery)->count(),

            'confirmed' => (clone $bookingQuery)
                ->where('status', 'confirmed')->count(),

            'cancelled' => (clone $bookingQuery)
                ->where('status', 'cancelled')->count(),

            'revenue' => (clone $bookingQuery)
                ->where('status', 'confirmed')
                ->sum('total_amount'),
        ];

        // Passenger summary
        $passengerCount = User::where('role', 'commuter')->count();

        // Vehicle summary
        $vehicleStats = [
            'total' => Vehicle::count(),
            'active' => Vehicle::where('status', 'active')->count(),
            'maintenance' => Vehicle::where('status', 'maintenance')->count(),
            'inactive' => Vehicle::where('status', 'inactive')->count(),
        ];

        // Route summary
        $routeStats = [
            'total' => TransitRoute::count(),
            'active' => TransitRoute::where('status', 'active')->count(),
            'inactive' => TransitRoute::where('status', 'inactive')->count(),
        ];

        // Active subscriptions
        $activeSubscriptions = UserSubscription::with('plan')
            ->where('status', 'active')
            ->whereDate('ends_at', '>=', today())
            ->count();

        // Estimated plan value, not actual collected payment
        $subscriptionPlanValue = UserSubscription::join(
                'subscription_plans',
                'user_subscriptions.subscription_plan_id',
                '=',
                'subscription_plans.id'
            )
            ->where('user_subscriptions.status', 'active')
            ->whereDate('user_subscriptions.ends_at', '>=', today())
            ->sum('subscription_plans.price');

        // Latest bookings within the selected date range
        $recentBookings = (clone $bookingQuery)
            ->with(['user', 'schedule.route'])
            ->latest()
            ->take(10)
            ->get();

        return view('manager.reports.index', compact(
            'bookingStats',
            'passengerCount',
            'vehicleStats',
            'routeStats',
            'activeSubscriptions',
            'subscriptionPlanValue',
            'recentBookings'
        ));
    }
}
