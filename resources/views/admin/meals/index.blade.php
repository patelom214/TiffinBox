@extends('layouts.app')
@section('title','Manage Meals')
@section('page-title','Manage Meals')
@section('content')

<div class="card-header" style="margin-bottom:20px">
    <div></div>
    <a href="{{ route('admin.meals.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Meal</a>
</div>

<div class="meals-grid">
    @forelse($meals as $meal)
    <div class="meal-card">
        <div class="meal-card-img">
            @if($meal->image)
                <img src="{{ asset('storage/' . $meal->image) }}" style="width:100%;height:100%;object-fit:cover">
            @else
                {{ $meal->category==='breakfast'?'🥐':($meal->category==='dinner'?'🍛':($meal->category==='snack'?'🍟':'🍱')) }}
            @endif
        </div>
        <div class="meal-card-body">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                <span class="badge badge-veg">🥦 Veg</span>
                <span class="badge" style="background:var(--bg3);color:var(--muted)">{{ $meal->category }}</span>
                @if(!$meal->is_active)<span class="badge badge-cancelled">Inactive</span>@endif
            </div>
            <div class="meal-card-title">{{ $meal->name }}</div>
            <div class="meal-card-desc">{{ Str::limit($meal->description,80) }}</div>
            @if($meal->calories)<div style="font-size:11px;color:var(--muted);margin-bottom:10px"><i class="fas fa-fire-alt" style="color:var(--primary)"></i> {{ $meal->calories }} kcal</div>@endif
            <div class="meal-card-meta">
                <span class="meal-price">₹{{ number_format($meal->price,2) }}</span>
                <div style="display:flex;gap:6px">
                    <a href="{{ route('admin.meals.edit', $meal) }}" class="btn btn-secondary btn-icon btn-sm"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.meals.delete', $meal) }}" method="POST" onsubmit="return confirm('Delete this meal?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-icon btn-sm" type="submit"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <section class="empty-state" style="grid-column:1/-1">
        <i class="fas fa-utensils"></i><p>No meals added yet.</p>
        <a href="{{ route('admin.meals.create') }}" class="btn btn-primary mt-4">Add First Meal</a>
    </section>
    @endforelse
</div>
<div class="pagination">{{ $meals->links() }}</div>
@endsection
