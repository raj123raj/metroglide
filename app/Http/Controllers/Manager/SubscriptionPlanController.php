<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class SubscriptionPlanController extends Controller
{
    // Display all subscription plans
    public function index(Request $request)
    {
        $query = SubscriptionPlan::withCount('subscriptions');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $plans = $query->latest()->paginate(10)->withQueryString();

        return view('manager.subscription-plans.index', compact('plans'));
    }

    // Show create form
    public function create()
    {
        return view('manager.subscription-plans.create');
    }

    // Store new subscription plan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        SubscriptionPlan::create($validated);

        return redirect()
            ->route('manager.subscription-plans.index')
            ->with('success', 'Subscription plan created successfully.');
    }

    // Show edit form
    public function edit(SubscriptionPlan $subscription_plan)
    {
        return view(
            'manager.subscription-plans.edit',
            ['plan' => $subscription_plan]
        );
    }

    // Update subscription plan
    public function update(Request $request, SubscriptionPlan $subscription_plan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        $subscription_plan->update($validated);

        return redirect()
            ->route('manager.subscription-plans.index')
            ->with('success', 'Subscription plan updated successfully.');
    }

    // Delete subscription plan
    public function destroy(SubscriptionPlan $subscription_plan)
    {
        if ($subscription_plan->subscriptions()->exists()) {
            return redirect()
                ->route('manager.subscription-plans.index')
                ->with('error', 'This plan cannot be deleted because commuters have subscriptions linked to it. You can deactivate it instead.');
        }

        $subscription_plan->delete();

        return redirect()
            ->route('manager.subscription-plans.index')
            ->with('success', 'Subscription plan deleted successfully.');
    }
}
