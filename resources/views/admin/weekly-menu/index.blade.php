@extends('layouts.app')
@section('title','Weekly Menu')
@section('page-title','Weekly Menu Schedule')
@section('content')

<div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start">

    <!-- Menu Schedule -->
    <div>
        @foreach($days as $day)
        <div class="day-row">
            <div class="day-label">{{ $day }}</div>
            <div class="day-meals">
                @foreach(['breakfast','lunch','dinner'] as $time)
                    @if(isset($menus[$day]))
                        @php $item = $menus[$day]->firstWhere('meal_time', $time); @endphp
                        @if($item)
                        <div class="meal-tag">
                            @if($item->meal->image)
                                <img src="{{ asset('storage/' . $item->meal->image) }}" alt="Meal" style="width:28px;height:28px;border-radius:6px;object-fit:cover;">
                            @else
                                <div style="width:28px;height:28px;border-radius:6px;background:rgba(249,115,22,.15);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:14px;">🍽️</div>
                            @endif
                            <span>{{ $item->meal->name }}</span>
                            <span class="meal-time">· {{ ucfirst($time) }}</span>
                            <span class="badge badge-veg" style="font-size:9px">🥦</span>
                        </div>
                        @else
                        <div class="meal-tag" style="opacity:.3;font-style:italic">No {{ $time }}</div>
                        @endif
                    @else
                    <div class="meal-tag" style="opacity:.3;font-style:italic">Empty day</div>
                    @endif
                @endforeach
            </div>
        </div>
        @endforeach
    </div>

    <!-- Add/Update Menu Panel -->
    <div class="card" style="position:sticky;top:20px">
        <div class="card-title" style="margin-bottom:18px"><i class="fas fa-pen text-primary"></i> Set Meal</div>
        <form action="{{ route('admin.weekly-menu.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Day</label>
                <select name="day" class="form-control" required>
                    @foreach($days as $d)
                    <option value="{{ $d }}">{{ $d }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Meal Time</label>
                <select name="meal_time" class="form-control" required>
                    <option value="breakfast">Breakfast</option>
                    <option value="lunch">Lunch</option>
                    <option value="dinner">Dinner</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Select Meal</label>
                <select name="meal_id" class="form-control" required>
                    @foreach($meals as $meal)
                    <option value="{{ $meal->id }}">{{ $meal->name }} ({{ $meal->type }})</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save"></i> Set Meal</button>
        </form>
    </div>
</div>
@endsection
