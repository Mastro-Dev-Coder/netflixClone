<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    /**
     * Display subscription plans page
     */
    public function index()
    {
        $subscriptions = Subscription::where('is_active', true)
            ->orderBy('price')
            ->get();

        $user = Auth::user();
        $currentSubscription = null;

        if ($user && $user->subscription_id) {
            $currentSubscription = Subscription::find($user->subscription_id);
        }

        return view('subscriptions', compact('subscriptions', 'currentSubscription'));
    }

    /**
     * Subscribe to a plan
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id'
        ]);

        $subscription = Subscription::findOrFail($request->subscription_id);
        $user = Auth::user();

        // Check if user already has this subscription
        if ($user->subscription_id === $subscription->id) {
            return redirect()->route('subscriptions')
                ->with('error', 'Hai già attivo questo abbonamento.');
        }

        // Update user's subscription
        $user->subscription_id = $subscription->id;
        $user->subscription_start = now();

        // Calculate end date based on billing cycle
        $endDate = now()->addDays($subscription->duration_days);
        $user->subscription_end = $endDate;

        $user->save();

        return redirect()->route('dashboard')
            ->with('success', 'Abbonamento attivato con successo! Benvenuto nel piano ' . $subscription->name);
    }

    /**
     * Cancel subscription
     */
    public function cancel()
    {
        $user = Auth::user();

        $user->subscription_id = null;
        $user->subscription_start = null;
        $user->subscription_end = null;

        $user->save();

        return redirect()->route('dashboard')
            ->with('success', 'Abbonamento cancellato con successo.');
    }
}
