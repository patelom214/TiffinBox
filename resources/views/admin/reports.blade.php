@extends('layouts.app')
@section('title','Reports')
@section('page-title','Reports & Analytics')
@section('content')

<div class="stats-grid" style="margin-bottom:24px">
    <div class="stat-card orange">
        <div class="stat-icon orange"><i class="fas fa-rupee-sign"></i></div>
        <div class="stat-value">₹{{ number_format($totalRevenue,0) }}</div>
        <div class="stat-label">Total Revenue</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon green"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ $totalUsers }}</div>
        <div class="stat-label">Total Users</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-icon blue"><i class="fas fa-file-contract"></i></div>
        <div class="stat-value">{{ $activeSubsCount }}</div>
        <div class="stat-label">Active Subscriptions</div>
    </div>
    <div class="stat-card purple">
        <div class="stat-icon purple"><i class="fas fa-tags"></i></div>
        <div class="stat-value">{{ $planStats->count() }}</div>
        <div class="stat-label">Total Plans</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">

    <!-- Monthly Revenue -->
    <div class="card">
        <div class="card-title" style="margin-bottom:20px"><i class="fas fa-chart-bar text-primary"></i> Monthly Revenue</div>
        @forelse($monthlyRevenue as $row)
        @php $months=['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']; @endphp
        <div style="display:flex;align-items:center;gap:14px;margin-bottom:12px">
            <div style="min-width:40px;font-size:12px;color:var(--muted)">{{ $months[$row->m] }}</div>
            <div style="flex:1;background:var(--bg3);border-radius:6px;height:28px;overflow:hidden">
                @php $pct = $totalRevenue > 0 ? min(100, ($row->total / $totalRevenue)*100) : 0; @endphp
                <div style="width:{{ $pct }}%;height:100%;background:linear-gradient(90deg,var(--primary),#fb923c);border-radius:6px;display:flex;align-items:center;padding-left:10px;font-size:11px;font-weight:700;color:#fff;transition:width .5s">
                    {{ $pct > 15 ? '₹'.number_format($row->total,0) : '' }}
                </div>
            </div>
            <div style="min-width:70px;text-align:right;font-size:13px;font-weight:700">₹{{ number_format($row->total,0) }}</div>
        </div>
        @empty
        <section class="empty-state"><i class="fas fa-chart-bar"></i><p>No revenue data yet</p></section>
        @endforelse
    </div>

    <!-- Plan Popularity -->
    <div class="card">
        <div class="card-title" style="margin-bottom:20px"><i class="fas fa-fire text-primary"></i> Plan Popularity</div>
        @forelse($planStats as $plan)
        <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid rgba(51,65,85,.4)">
            <div>
                <div style="font-weight:600;font-size:14px">{{ $plan->name }}</div>
                <span class="badge badge-{{ $plan->type }}">{{ $plan->type }}</span>
            </div>
            <div style="text-align:right">
                <div style="font-size:22px;font-weight:800;color:var(--primary)">{{ $plan->subscriptions_count }}</div>
                <div style="font-size:11px;color:var(--muted)">subscribers</div>
            </div>
        </div>
        @empty
        <section class="empty-state"><i class="fas fa-tags"></i><p>No plan data yet</p></section>
        @endforelse
    </div>
</div>
@endsection
