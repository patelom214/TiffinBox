@extends('layouts.app')
@section('title','Admin Dashboard')
@section('page-title','Admin Dashboard')
@section('content')

<div class="stats-grid">
    <div class="stat-card orange">
        <div class="stat-icon orange"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ $totalUsers }}</div>
        <div class="stat-label">Total Users</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon green"><i class="fas fa-file-contract"></i></div>
        <div class="stat-value">{{ $activeSubscriptions }}</div>
        <div class="stat-label">Active Subscriptions</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-icon blue"><i class="fas fa-rupee-sign"></i></div>
        <div class="stat-value">₹{{ number_format($totalRevenue,0) }}</div>
        <div class="stat-label">Total Revenue</div>
    </div>
    <div class="stat-card purple">
        <div class="stat-icon purple"><i class="fas fa-truck"></i></div>
        <div class="stat-value">{{ $todayDeliveries }}</div>
        <div class="stat-label">Today's Deliveries</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
    <!-- Recent Subscriptions -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-file-contract text-primary"></i> Recent Subscriptions</div>
            <a href="{{ route('admin.subscriptions') }}" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>User</th><th>Plan</th><th>Status</th><th>Expires</th></tr></thead>
                <tbody>
                    @forelse($recentSubscriptions as $sub)
                    <tr>
                        <td>
                            <div style="font-weight:600;font-size:13px">{{ $sub->user->name }}</div>
                            <div style="font-size:11px;color:var(--muted)">{{ $sub->user->email }}</div>
                        </td>
                        <td style="font-size:13px">{{ $sub->plan->name }}</td>
                        <td><span class="badge badge-{{ $sub->status }}">{{ $sub->status }}</span></td>
                        <td style="font-size:12px;color:var(--muted)">{{ $sub->end_date->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:28px">No subscriptions yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Payments -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-receipt text-primary"></i> Recent Payments</div>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>User</th><th>Amount</th><th>Method</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($recentPayments as $p)
                    <tr>
                        <td style="font-size:13px;font-weight:600">{{ $p->user->name }}</td>
                        <td style="font-weight:700;color:var(--primary)">₹{{ number_format($p->amount,2) }}</td>
                        <td style="font-size:12px">{{ ucfirst($p->payment_method) }}</td>
                        <td><span class="badge badge-{{ $p->status }}">{{ $p->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:28px">No payments yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:24px">
    <a href="{{ route('admin.plans.create') }}" class="card" style="text-align:center;text-decoration:none;padding:20px;transition:all .2s" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
        <div style="font-size:28px;margin-bottom:10px">📋</div>
        <div style="font-weight:700">Add Plan</div>
        <div style="font-size:12px;color:var(--muted);margin-top:4px">Create new subscription plan</div>
    </a>
    <a href="{{ route('admin.meals.create') }}" class="card" style="text-align:center;text-decoration:none;padding:20px;transition:all .2s" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
        <div style="font-size:28px;margin-bottom:10px">🍛</div>
        <div style="font-weight:700">Add Meal</div>
        <div style="font-size:12px;color:var(--muted);margin-top:4px">Add new meal to menu</div>
    </a>
    <a href="{{ route('admin.weekly-menu') }}" class="card" style="text-align:center;text-decoration:none;padding:20px;transition:all .2s" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
        <div style="font-size:28px;margin-bottom:10px">📅</div>
        <div style="font-weight:700">Weekly Menu</div>
        <div style="font-size:12px;color:var(--muted);margin-top:4px">Set week's meal schedule</div>
    </a>
    <a href="{{ route('admin.reports') }}" class="card" style="text-align:center;text-decoration:none;padding:20px;transition:all .2s" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
        <div style="font-size:28px;margin-bottom:10px">📊</div>
        <div style="font-weight:700">Reports</div>
        <div style="font-size:12px;color:var(--muted);margin-top:4px">View analytics & stats</div>
    </a>
</div>
@endsection
