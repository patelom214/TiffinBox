<?php

namespace App\Http\Controllers;

use App\Models\MealSelection;
use App\Models\Subscription;
use App\Models\WeeklyMenu;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function mySubscriptions()
    {
        $subscriptions = Subscription::with('plan')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
        return view('user.subscriptions', compact('subscriptions'));
    }

    public function mealSelections()
    {
        $user = Auth::user();
        $activeSubscription = Subscription::where('user_id', $user->id)
            ->where('status', 'active')->with('plan')->latest()->first();

        $days  = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $menus = WeeklyMenu::with('meal')->where('is_active', true)->get()->groupBy('day');

        $selections = [];
        if ($activeSubscription) {
            $selections = MealSelection::where('subscription_id', $activeSubscription->id)
                ->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()])
                ->with('meal')->get()->keyBy(fn($s) => $s->date->format('l'));
        }

        return view('user.meal-selections', compact('activeSubscription', 'days', 'menus', 'selections'));
    }

    public function skipMeal(MealSelection $mealSelection)
    {
        if ($mealSelection->subscription->user_id !== Auth::id()) abort(403);
        $mealSelection->update(['status' => 'skipped']);
        return back()->with('success', 'Meal skipped for that day.');
    }

    public function unskhipMeal(MealSelection $mealSelection)
    {
        if ($mealSelection->subscription->user_id !== Auth::id()) abort(403);
        $mealSelection->update(['status' => 'active']);
        return back()->with('success', 'Meal restored!');
    }

    public function paymentHistory()
    {
        $payments = Payment::where('user_id', Auth::id())->latest()->paginate(10);
        return view('user.payments', compact('payments'));
    }

    public function addWallet(Request $request)
    {
        $data = $request->validate([
            'amount'          => 'required|numeric|min:10|max:10000',
            'payment_method'  => 'required|in:upi,card,netbanking',
            'transaction_id'  => 'nullable|string|min:6|max:100',
        ]);

        $user = Auth::user();

        $isUpi = $data['payment_method'] === 'upi';
        if ($isUpi) {
            // Require a UPI reference/UTR for manual verification
            $request->validate(['transaction_id' => 'required|string|min:6|max:100']);
        }

        $status      = $isUpi ? 'pending' : 'completed';
        $transaction = $data['transaction_id'] ?? ($isUpi ? null : 'WAL' . strtoupper(uniqid()));
        $notes       = $isUpi
            ? 'Wallet top-up via UPI – pending admin verification'
            : 'Wallet top-up';

        // Credit immediately only for non-UPI flows (mocked gateway success)
        if ($status === 'completed') {
            $user->increment('wallet_balance', $data['amount']);
        }

        Payment::create([
            'user_id'        => $user->id,
            'amount'         => $data['amount'],
            'status'         => $status,
            'payment_method' => $data['payment_method'],
            'transaction_id' => $transaction,
            'notes'          => $notes,
            'paid_at'        => $status === 'completed' ? now() : null,
        ]);

        $message = $status === 'pending'
            ? "UPI reference submitted. We'll add ₹{$data['amount']} after admin verifies your UTR."
            : "₹{$data['amount']} added to wallet!";

        return back()->with('success', $message);
    }

    public function walletTopup()
    {
        $user = Auth::user();

        $pending = Payment::where('user_id', $user->id)
            ->whereNull('subscription_id')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $recent = Payment::where('user_id', $user->id)
            ->whereNull('subscription_id')
            ->latest()
            ->take(10)
            ->get();

        return view('user.wallet', compact('user', 'pending', 'recent'));
    }

    public function profile()
    {
        return view('user.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'phone'         => 'nullable|string|max:15',
            'address'       => 'nullable|string|max:500',
            'profile_image' => 'nullable|image|max:2048',
        ]);
        
        if ($request->hasFile('profile_image')) {
            if ($user->profile_image && \Storage::exists('public/' . $user->profile_image)) {
                \Storage::delete('public/' . $user->profile_image);
            }
            $data['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $user->update($data);
        return back()->with('success', 'Profile updated!');
    }
}
