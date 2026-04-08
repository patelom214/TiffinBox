@extends('layouts.app')
@section('title','Manage Plans')
@section('page-title','Subscription Plans')
@section('content')

<div class="card-header" style="margin-bottom:20px">
    <div></div>
    <a href="{{ route('admin.plans.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Plan</a>
</div>

<div class="plans-grid">
    @forelse($plans as $plan)
    <div class="plan-card {{ $plan->is_popular?'popular':'' }}">
        @if($plan->is_popular)<div class="popular-badge">⭐ Most Popular</div>@endif
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:12px">
            <div>
                <div class="plan-type">{{ $plan->type }}</div>
                <div class="plan-name">{{ $plan->name }}</div>
            </div>
            <span class="badge {{ $plan->is_active?'badge-active':'badge-cancelled' }}">{{ $plan->is_active?'Active':'Inactive' }}</span>
        </div>
        <p style="font-size:13px;color:var(--muted);margin-bottom:14px;line-height:1.6">{{ $plan->description }}</p>
        <div class="plan-price">₹{{ number_format($plan->price,0) }}<span>/{{ $plan->duration_days }} days</span></div>
        <div style="font-size:12px;color:var(--muted);margin:8px 0 14px">{{ $plan->meals_per_day }} meal(s)/day</div>
        <ul class="plan-features">
            @foreach($plan->featuresArray as $f)
            <li><i class="fas fa-check-circle"></i>{{ $f }}</li>
            @endforeach
        </ul>
        <div style="display:flex;gap:8px;margin-top:16px">
            <a href="{{ route('admin.plans.edit', $plan) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center"><i class="fas fa-edit"></i> Edit</a>
            <form action="{{ route('admin.plans.delete', $plan) }}" method="POST" onsubmit="return confirm('Delete this plan?')" style="flex:1">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm w-100"><i class="fas fa-trash"></i> Delete</button>
            </form>
        </div>
    </div>
    @empty
    <section class="empty-state" style="grid-column:1/-1">
        <i class="fas fa-tags"></i><p>No plans created yet.</p>
        <a href="{{ route('admin.plans.create') }}" class="btn btn-primary mt-4">Create First Plan</a>
    </section>
    @endforelse
</div>
@endsection
