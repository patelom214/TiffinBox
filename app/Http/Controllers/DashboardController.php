<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Payment;
use App\Models\MealSelection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function userDashboard()
    {
        $user = Auth::user();
        $activeSubscription = Subscription::with('plan')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->latest()
            ->first();
        $pendingSubscription = Subscription::with('plan')
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->latest()
            ->first();

        $todayMeals = collect([]);
        if ($activeSubscription) {
            $todayMeals = MealSelection::with('meal')
                ->where('subscription_id', $activeSubscription->id)
                ->whereDate('date', today())
                ->get();
        }

        $recentPayments = Payment::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $totalSubscriptions = Subscription::where('user_id', $user->id)->count();
        $totalSpent = Payment::where('user_id', $user->id)->where('status', 'completed')->sum('amount');
        $skippedMeals = MealSelection::whereHas('subscription', fn($q) => $q->where('user_id', $user->id))
            ->where('status', 'skipped')->count();

        return view('user.dashboard', compact(
            'user', 'activeSubscription', 'pendingSubscription', 'todayMeals',
            'recentPayments', 'totalSubscriptions', 'totalSpent', 'skippedMeals'
        ));
    }

    public function adminDashboard()
    {
        $totalUsers = \App\Models\User::where('role', 'user')->count();
        $activeSubscriptions = Subscription::where('status', 'active')->count();
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $todayDeliveries = MealSelection::whereDate('date', today())->where('status', 'pending')->count();

        $recentSubscriptions = Subscription::with(['user', 'plan'])->latest()->take(8)->get();
        $recentPayments = Payment::with('user')->latest()->take(8)->get();

        $monthlyRevenue = Payment::where('status', 'completed')
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'activeSubscriptions', 'totalRevenue',
            'todayDeliveries', 'recentSubscriptions', 'recentPayments', 'monthlyRevenue'
        ));
    }
}
