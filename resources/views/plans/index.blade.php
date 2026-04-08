@extends('layouts.app')
@section('title','Browse Plans')
@section('page-title','Subscription Plans')
@section('content')

<div style="text-align:center;margin-bottom:36px">
    <h2 style="font-size:28px;font-weight:800">Choose Your Perfect Plan</h2>
    <p style="color:var(--muted);margin-top:8px">Fresh, home-style meals delivered to your doorstep daily</p>
</div>

@if($userSubscription)
<div class="alert alert-warning" style="margin-bottom:28px">
    <i class="fas fa-info-circle"></i>
    You already have an active <strong>{{ $userSubscription->plan->name }}</strong> plan (expires {{ $userSubscription->end_date->format('d M Y') }}).
    <a href="{{ route('user.subscriptions') }}" style="color:var(--warning);font-weight:700;margin-left:8px">Manage →</a>
</div>
@endif

<div class="plans-grid">
    @forelse($plans as $plan)
    <div class="plan-card {{ $plan->is_popular ? 'popular' : '' }}">
        @if($plan->is_popular)
        <div class="popular-badge">⭐ Most Popular</div>
        @endif
        <div class="plan-type">{{ $plan->type }} plan</div>
        <div class="plan-name">{{ $plan->name }}</div>
        <p style="font-size:13px;color:var(--muted);margin:8px 0 16px;line-height:1.6">{{ $plan->description }}</p>
        <div class="plan-price">₹{{ number_format($plan->price,0) }}<span>/{{ $plan->duration_days }} days</span></div>

        <ul class="plan-features">
            <li><i class="fas fa-check-circle"></i>{{ $plan->meals_per_day }} meal(s) per day</li>
            <li><i class="fas fa-check-circle"></i>{{ $plan->duration_days }}-day plan</li>
            @foreach($plan->featuresArray as $feature)
            <li><i class="fas fa-check-circle"></i>{{ $feature }}</li>
            @endforeach
        </ul>

        @if(!$userSubscription)
        <a href="{{ route('plans.subscribe', $plan) }}" class="btn btn-primary w-100">
            <i class="fas fa-bolt"></i> Subscribe Now
        </a>
        @else
        <button class="btn btn-secondary w-100" disabled style="opacity:.5;cursor:not-allowed">
            <i class="fas fa-lock"></i> Already Subscribed
        </button>
        @endif
    </div>
    @empty
    <section class="empty-state" style="grid-column:1/-1">
        <i class="fas fa-tags"></i><p>No plans available right now.</p>
    </section>
    @endforelse
</div>
@endsection
