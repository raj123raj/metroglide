<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    // Display all commuter feedback
    public function index(Request $request)
    {
        $query = Feedback::with(['user', 'booking.schedule.route']);

        // Search by commuter name
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // Filter by rating
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $feedbacks = $query->latest()->paginate(10)->withQueryString();

        return view('manager.feedback.index', compact('feedbacks'));
    }
}
