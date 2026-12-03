<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\TransitRoute;
use App\Models\UserSubscription;

class DashboardController extends Controller
{
    public function manager()
    {
        $dashboardStats = [
            'passengers' => User::where('role', 'commuter')->count(),

            'drivers' => \App\Models\Driver::count(),

            'vehicles' => Vehicle::where('status', 'active')->count(),

            'routes' => TransitRoute::where('status', 'active')->count(),

            'bookings' => Booking::count(),

            'confirmedBookings' => Booking::where('status', 'confirmed')->count(),

            'revenue' => Booking::where('status', 'confirmed')
                ->sum('total_amount'),

            'subscriptions' => UserSubscription::where('status', 'active')
                ->whereDate('ends_at', '>=', today())
                ->count(),
        ];

        return view('manager.dashboard', compact('dashboardStats'));
    }

    public function commuter()
    {
        return view('commuter.dashboard');
    }
}
