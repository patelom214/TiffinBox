<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::active()->orderBy('price')->get();
        $userSubscription = null;

        if (Auth::check()) {
            $userSubscription = Subscription::where('user_id', Auth::id())
                ->whereIn('status', ['active', 'paused'])
                ->with('plan')
                ->latest()
                ->first();
        }

        return view('plans.index', compact('plans', 'userSubscription'));
    }

    public function subscribe(Request $request, Plan $plan)
    {
        $request->validate([
            'meal_preference' => 'required|in:veg,non-veg,both',
            'delivery_time'   => 'required|in:morning,afternoon,evening',
            'delivery_address' => 'required|string|max:500',
            'payment_method'  => 'required|in:wallet,upi,card,netbanking,cash',
            'transaction_id'  => 'nullable|string|min:6|max:100',
        ]);

        $user = Auth::user();

        // Check if user already has active subscription
        $existing = Subscription::where('user_id', $user->id)
            ->whereIn('status', ['active', 'pending'])
            ->first();
        if ($existing) {
            return back()->with('error', 'You already have an active subscription. Please cancel it first.');
        }

        $paymentMethod     = $request->payment_method;
        $subscriptionStatus = 'active';
        $paymentStatus      = 'completed';
        $transactionId      = $request->transaction_id ?? 'TXN' . strtoupper(uniqid());
        $notes              = 'Subscription payment';

        // UPI flow: collect txn id and mark pending for manual verification
        if ($paymentMethod === 'upi') {
            $request->validate(['transaction_id' => 'required|string|min:6|max:100']);
            $subscriptionStatus = 'pending';
            $paymentStatus      = 'pending';
            $notes              = 'UPI payment – pending admin verification';
        }

        // Wallet payment
        if ($paymentMethod === 'wallet') {
            if ($user->wallet_balance < $plan->price) {
                return back()->with('error', 'Insufficient wallet balance. Please add funds.');
            }
            $user->decrement('wallet_balance', $plan->price);
        }

        $startDate = now();
        $endDate = now()->addDays($plan->duration_days);

        $subscription = Subscription::create([
            'user_id'          => $user->id,
            'plan_id'          => $plan->id,
            'start_date'       => $startDate,
            'end_date'         => $endDate,
            'status'           => $subscriptionStatus,
            'meal_preference'  => $request->meal_preference,
            'delivery_time'    => $request->delivery_time,
            'delivery_address' => $request->delivery_address,
            'auto_renew'       => $request->has('auto_renew'),
        ]);

        Payment::create([
            'user_id'         => $user->id,
            'subscription_id' => $subscription->id,
            'amount'          => $plan->price,
            'status'          => $paymentStatus,
            'payment_method'  => $paymentMethod,
            'transaction_id'  => $transactionId,
            'notes'           => $notes,
            'paid_at'         => $paymentStatus === 'completed' ? now() : null,
        ]);

        $message = $paymentStatus === 'pending'
            ? "Payment submitted! We'll activate {$plan->name} once admin verifies your UPI transaction."
            : "🎉 Subscribed to {$plan->name} successfully!";

        return redirect()->route('user.dashboard')->with('success', $message);
    }

    public function cancel(Subscription $subscription)
    {
        if ($subscription->user_id !== Auth::id()) {
            abort(403);
        }
        $subscription->update(['status' => 'cancelled']);
        return redirect()->route('user.dashboard')->with('success', 'Subscription cancelled.');
    }

    public function pause(Subscription $subscription)
    {
        if ($subscription->user_id !== Auth::id()) {
            abort(403);
        }
        $subscription->update(['status' => 'paused']);
        return redirect()->route('user.dashboard')->with('success', 'Subscription paused.');
    }

    public function resume(Subscription $subscription)
    {
        if ($subscription->user_id !== Auth::id()) {
            abort(403);
        }
        $subscription->update(['status' => 'active']);
        return redirect()->route('user.dashboard')->with('success', 'Subscription resumed!');
    }
}
