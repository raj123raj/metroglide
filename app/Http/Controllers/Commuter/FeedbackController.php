<?php

namespace App\Http\Controllers\Commuter;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    // Display completed journeys eligible for feedback
    public function index()
    {
        $bookings = Booking::with(['schedule.route', 'feedback'])
            ->where('user_id', Auth::id())
            ->where('status', 'confirmed')
            ->whereHas('schedule', function ($query) {
                $query->where('status', 'completed')
                      ->where('arrival_at', '<=', now());
            })
            ->latest()
            ->get();

        $feedbacks = Feedback::with(['booking.schedule.route'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view(
            'commuter.feedback.index',
            compact('bookings', 'feedbacks')
        );
    }

    // Store commuter feedback
    public function store(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'You are not authorised to provide feedback for this booking.');
        }

        if ($booking->status !== 'confirmed' ||
            !$booking->schedule ||
            $booking->schedule->status !== 'completed' ||
            $booking->schedule->arrival_at > now()) {
            return back()->with('error', 'Feedback is available only for completed journeys.');
        }

        if ($booking->feedback()->exists()) {
            return back()->with('error', 'Feedback has already been submitted for this journey.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comments' => 'nullable|string|max:1000',
        ]);

        Feedback::create([
            'user_id' => Auth::id(),
            'booking_id' => $booking->id,
            'rating' => $validated['rating'],
            'comments' => $validated['comments'] ?? null,
        ]);

        return redirect()
            ->route('commuter.feedback.index')
            ->with('success', 'Thank you! Your feedback has been submitted.');
    }
}
