@extends('layouts.app')
@section('title','Meal Selections')
@section('page-title','Weekly Meal Selections')
@section('content')

@if(!$activeSubscription)
<div class="alert alert-warning">
    <i class="fas fa-exclamation-circle"></i>
    You don't have an active subscription. <a href="{{ route('plans.index') }}" style="color:var(--warning);font-weight:700">Browse Plans →</a>
</div>
@else
<div class="alert alert-success"><i class="fas fa-info-circle"></i>
    Plan: <strong>{{ $activeSubscription->plan->name }}</strong> · Expires: <strong>{{ $activeSubscription->end_date->format('d M Y') }}</strong>
</div>

@foreach($days as $day)
<div class="day-row" style="margin-bottom:12px">
    <div class="day-label">{{ $day }}</div>
    <div class="day-meals" style="flex:1">
        @if(isset($menus[$day]) && $menus[$day]->count())
            @foreach($menus[$day] as $menu)
            <div class="meal-tag {{ isset($selections[$day]) && $selections[$day]->status==='skipped' ? 'skipped' : '' }}">
                @if($menu->meal->image)
                    <img src="{{ asset('storage/' . $menu->meal->image) }}" alt="Meal" style="width:28px;height:28px;border-radius:6px;object-fit:cover;">
                @else
                    <div style="width:28px;height:28px;border-radius:6px;background:rgba(249,115,22,.15);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:14px;">🍽️</div>
                @endif
                <span>{{ $menu->meal->name }}</span>
                <span class="meal-time">· {{ ucfirst($menu->meal_time) }}</span>
                <span class="badge {{ $menu->meal->type=='veg'?'badge-veg':'badge-nonveg' }}" style="font-size:9px">{{ $menu->meal->type }}</span>
            </div>
            @endforeach
        @else
        <span style="font-size:13px;color:var(--muted);font-style:italic">No meals scheduled</span>
        @endif
    </div>
    @if(isset($selections[$day]))
        @if($selections[$day]->status === 'skipped')
        <form action="{{ route('meal.unskip', $selections[$day]) }}" method="POST">
            @csrf @method('PATCH')
            <button class="btn btn-success btn-sm"><i class="fas fa-undo"></i> Unskip</button>
        </form>
        @else
        <form action="{{ route('meal.skip', $selections[$day]) }}" method="POST">
            @csrf @method('PATCH')
            <button class="btn btn-secondary btn-sm"><i class="fas fa-forward"></i> Skip</button>
        </form>
        @endif
    @endif
</div>
@endforeach
@endif
@endsection
