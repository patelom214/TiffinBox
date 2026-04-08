<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meal;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Payment;
use App\Models\WeeklyMenu;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ─── MEALS ──────────────────────────────────────────
    public function meals()
    {
        $meals = Meal::latest()->paginate(10);
        return view('admin.meals.index', compact('meals'));
    }

    public function createMeal()
    {
        return view('admin.meals.create');
    }

    public function storeMeal(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category'    => 'required|in:breakfast,lunch,dinner,snack',
            'calories'    => 'nullable|integer',
            'image'       => 'nullable|image|max:5120',
        ]);
        $data['type']      = 'veg'; // Pure veg service
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('meals', 'public');
        }

        Meal::create($data);
        return redirect()->route('admin.meals')->with('success', 'Meal added successfully!');
    }

    public function editMeal(Meal $meal)
    {
        return view('admin.meals.edit', compact('meal'));
    }

    public function updateMeal(Request $request, Meal $meal)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category'    => 'required|in:breakfast,lunch,dinner,snack',
            'calories'    => 'nullable|integer',
            'image'       => 'nullable|image|max:5120',
        ]);
        $data['type']      = 'veg'; // Pure veg service
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($meal->image && \Storage::exists('public/' . $meal->image)) {
                \Storage::delete('public/' . $meal->image);
            }
            $data['image'] = $request->file('image')->store('meals', 'public');
        }

        $meal->update($data);
        return redirect()->route('admin.meals')->with('success', 'Meal updated!');
    }

    public function deleteMeal(Meal $meal)
    {
        if ($meal->image && \Storage::exists('public/' . $meal->image)) {
            \Storage::delete('public/' . $meal->image);
        }
        $meal->delete();
        return back()->with('success', 'Meal deleted.');
    }

    // ─── PLANS ──────────────────────────────────────────
    public function plans()
    {
        $plans = Plan::latest()->get();
        return view('admin.plans.index', compact('plans'));
    }

    public function createPlan()
    {
        return view('admin.plans.create');
    }

    public function storePlan(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'type'          => 'required|in:weekly,monthly',
            'price'         => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'meals_per_day' => 'required|integer|min:1|max:3',
            'features'      => 'nullable|string',
        ]);
        $data['is_active']  = $request->has('is_active');
        $data['is_popular'] = $request->has('is_popular');

        // Store features as JSON array
        if (!empty($data['features'])) {
            $features = array_filter(array_map('trim', explode("\n", $data['features'])));
            $data['features'] = json_encode(array_values($features));
        }

        Plan::create($data);
        return redirect()->route('admin.plans')->with('success', 'Plan created successfully!');
    }

    public function editPlan(Plan $plan)
    {
        $featuresText = '';
        if ($plan->features) {
            $arr = json_decode($plan->features, true);
            $featuresText = is_array($arr) ? implode("\n", $arr) : '';
        }
        return view('admin.plans.edit', compact('plan', 'featuresText'));
    }

    public function updatePlan(Request $request, Plan $plan)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'type'          => 'required|in:weekly,monthly',
            'price'         => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'meals_per_day' => 'required|integer|min:1|max:3',
            'features'      => 'nullable|string',
        ]);
        $data['is_active']  = $request->has('is_active');
        $data['is_popular'] = $request->has('is_popular');

        if (!empty($data['features'])) {
            $features = array_filter(array_map('trim', explode("\n", $data['features'])));
            $data['features'] = json_encode(array_values($features));
        }

        $plan->update($data);
        return redirect()->route('admin.plans')->with('success', 'Plan updated!');
    }

    public function deletePlan(Plan $plan)
    {
        $plan->delete();
        return back()->with('success', 'Plan deleted.');
    }

    // ─── USERS ──────────────────────────────────────────
    public function users()
    {
        $users = User::where('role', 'user')->withCount('subscriptions')->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function toggleUser(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'User status updated.');
    }

    // ─── SUBSCRIPTIONS ──────────────────────────────────
    public function subscriptions()
    {
        $subscriptions = Subscription::with(['user', 'plan'])->latest()->paginate(10);
        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    // ─── WEEKLY MENU ────────────────────────────────────
    public function weeklyMenu()
    {
        $days  = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $menus = WeeklyMenu::with('meal')->get()->groupBy('day');
        $meals = Meal::active()->get();
        return view('admin.weekly-menu.index', compact('days', 'menus', 'meals'));
    }

    public function storeWeeklyMenu(Request $request)
    {
        $request->validate([
            'day'       => 'required',
            'meal_id'   => 'required|exists:meals,id',
            'meal_time' => 'required|in:breakfast,lunch,dinner',
        ]);

        WeeklyMenu::updateOrCreate(
            ['day' => $request->day, 'meal_time' => $request->meal_time],
            ['meal_id' => $request->meal_id, 'is_active' => true]
        );

        return back()->with('success', 'Menu updated!');
    }

    // ─── REPORTS ────────────────────────────────────────
    public function reports()
    {
        $totalRevenue     = Payment::where('status', 'completed')->sum('amount');
        $monthlyRevenue   = Payment::where('status', 'completed')
            ->selectRaw('YEAR(created_at) y, MONTH(created_at) m, SUM(amount) total')
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->orderByRaw('YEAR(created_at) DESC, MONTH(created_at) DESC')
            ->take(6)->get();
        $planStats        = Plan::withCount('subscriptions')->get();
        $totalUsers       = User::where('role', 'user')->count();
        $activeSubsCount  = Subscription::where('status', 'active')->count();
        return view('admin.reports', compact(
            'totalRevenue', 'monthlyRevenue', 'planStats', 'totalUsers', 'activeSubsCount'
        ));
    }

    // ─── PAYMENTS ──────────────────────────────────────
    public function payments()
    {
        $pending = Payment::with(['user','subscription.plan'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        $recent = Payment::with('user')
            ->latest()
            ->take(8)
            ->get();

        return view('admin.payments.index', compact('pending','recent'));
    }

    public function approvePayment(Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Payment already processed.');
        }

        $payment->update([
            'status'  => 'completed',
            'paid_at' => now(),
            'notes'   => $payment->notes ?? 'Approved manually by admin',
        ]);

        if ($payment->subscription && $payment->subscription->plan) {
            $plan = $payment->subscription->plan;
            $payment->subscription->update([
                'status'     => 'active',
                'start_date' => now(),
                'end_date'   => now()->addDays($plan->duration_days),
            ]);
        } else {
            // Wallet top-up: credit balance once verified
            $payment->user->increment('wallet_balance', $payment->amount);
        }

        $msg = $payment->subscription ? 'Payment approved & subscription activated.' : 'Wallet top-up verified and credited.';
        return back()->with('success', $msg);
    }

    public function rejectPayment(Request $request, Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Payment already processed.');
        }

        $payment->update([
            'status' => 'failed',
            'notes'  => $request->input('reason') ?: $payment->notes,
        ]);

        if ($payment->subscription) {
            $payment->subscription->update(['status' => 'cancelled']);
        }

        return back()->with('success', 'Payment rejected.');
    }
}
