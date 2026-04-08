@extends('layouts.app')
@section('title','Edit Plan')
@section('page-title','Edit Plan')
@section('content')
<div style="max-width:680px;margin:0 auto">
<div class="card">
    <form action="{{ route('admin.plans.update', $plan) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Plan Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name',$plan->name) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Plan Type *</label>
                <select name="type" class="form-control" required>
                    <option value="weekly" {{ $plan->type=='weekly'?'selected':'' }}>Weekly</option>
                    <option value="monthly" {{ $plan->type=='monthly'?'selected':'' }}>Monthly</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="2">{{ old('description',$plan->description) }}</textarea>
        </div>
        <div class="form-row-3">
            <div class="form-group">
                <label class="form-label">Price (₹) *</label>
                <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price',$plan->price) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Duration (days) *</label>
                <input type="number" name="duration_days" class="form-control" value="{{ old('duration_days',$plan->duration_days) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Meals Per Day *</label>
                <select name="meals_per_day" class="form-control" required>
                    @foreach([1,2,3] as $n)
                    <option value="{{ $n }}" {{ $plan->meals_per_day==$n?'selected':'' }}>{{ $n }} meal/day</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Features (one per line)</label>
            <textarea name="features" class="form-control" rows="4">{{ old('features',$featuresText) }}</textarea>
        </div>
        <div style="display:flex;gap:24px;margin-bottom:20px">
            <div class="form-check">
                <input type="checkbox" name="is_active" id="is_active" {{ $plan->is_active?'checked':'' }}>
                <label for="is_active">Active</label>
            </div>
            <div class="form-check">
                <input type="checkbox" name="is_popular" id="is_popular" {{ $plan->is_popular?'checked':'' }}>
                <label for="is_popular">Mark as Popular</label>
            </div>
        </div>
        <div style="display:flex;gap:12px">
            <a href="{{ route('admin.plans') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
            <button type="submit" class="btn btn-primary ms-auto"><i class="fas fa-save"></i> Update Plan</button>
        </div>
    </form>
</div>
</div>
@endsection
