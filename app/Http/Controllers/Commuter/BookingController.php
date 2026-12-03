<?php

namespace App\Http\Controllers\Commuter;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    // Display available journeys and search results.
    public function index(Request $request)
    {
        $query = Schedule::with(['route', 'vehicle', 'driver'])
            ->where('status', 'scheduled')
            ->where('departure_at', '>', now())
            ->where('seats_available', '>', 0);

        if ($request->filled('origin')) {
            $query->whereHas('route', function ($q) use ($request) {
                $q->where('origin', 'like', '%' . $request->origin . '%');
            });
        }

        if ($request->filled('destination')) {
            $query->whereHas('route', function ($q) use ($request) {
                $q->where('destination', 'like', '%' . $request->destination . '%');
            });
        }

        if ($request->filled('travel_date')) {
            $query->whereDate('departure_at', $request->travel_date);
        }

        $schedules = $query->orderBy('departure_at')
            ->paginate(10)
            ->withQueryString();

        return view('commuter.bookings.index', compact('schedules'));
    }

    // Book seats for a selected journey.
    public function store(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'seats_booked' => 'required|integer|min:1|max:10',
        ]);

        $booking = DB::transaction(function () use ($schedule, $validated) {

            // Lock the schedule while checking and updating available seats.
            $lockedSchedule = Schedule::whereKey($schedule->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedSchedule->status !== 'scheduled' ||
                $lockedSchedule->departure_at <= now()
            ) {
                throw ValidationException::withMessages([
                    'seats_booked' => 'This journey is no longer available for booking.',
                ]);
            }

            if ($lockedSchedule->seats_available < $validated['seats_booked']) {
                throw ValidationException::withMessages([
                    'seats_booked' => 'Not enough seats are available.',
                ]);
            }

            $lockedSchedule->load('route');

            $fare = $lockedSchedule->route->base_fare;
            $totalAmount = $fare * $validated['seats_booked'];

            $newBooking = Booking::create([
                'booking_reference' => strtoupper(Str::random(10)),
                'user_id' => Auth::id(),
                'schedule_id' => $lockedSchedule->id,
                'seats_booked' => $validated['seats_booked'],
                'total_amount' => $totalAmount,
                'status' => 'confirmed',
            ]);

            $lockedSchedule->decrement(
                'seats_available',
                $validated['seats_booked']
            );

            return $newBooking;
        });

        return redirect()
            ->route('commuter.bookings.my')
            ->with('success', 'Journey booked successfully. Your reference is ' .
                $booking->booking_reference);
    }

    // Display bookings belonging to the logged-in commuter.
    public function myBookings()
    {
        $bookings = Booking::with('schedule.route', 'schedule.vehicle')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('commuter.bookings.my', compact('bookings'));
    }

    // Cancel a confirmed booking and restore available seats.
    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        DB::transaction(function () use ($booking) {

            $lockedBooking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBooking->status !== 'confirmed') {
                throw ValidationException::withMessages([
                    'booking' => 'Only confirmed bookings can be cancelled.',
                ]);
            }

            $lockedSchedule = Schedule::whereKey($lockedBooking->schedule_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSchedule->departure_at <= now()) {
                throw ValidationException::withMessages([
                    'booking' => 'This booking cannot be cancelled after departure.',
                ]);
            }

            $lockedBooking->update([
                'status' => 'cancelled',
            ]);

            $lockedSchedule->increment(
                'seats_available',
                $lockedBooking->seats_booked
            );
        });

        return redirect()
            ->route('commuter.bookings.my')
            ->with('success', 'Booking cancelled successfully. Available seats have been restored.');
    }
}
