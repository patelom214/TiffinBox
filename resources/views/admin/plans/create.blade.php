@extends('layouts.app')
@section('title','Create Plan')
@section('page-title','Create Subscription Plan')
@section('content')
<div style="max-width:680px;margin:0 auto">
<div class="card">
    <form action="{{ route('admin.plans.store') }}" method="POST">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Plan Name *</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Basic Weekly" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Plan Type *</label>
                <select name="type" class="form-control" required>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="2" placeholder="Brief plan description...">{{ old('description') }}</textarea>
        </div>
        <div class="form-row-3">
            <div class="form-group">
                <label class="form-label">Price (₹) *</label>
                <input type="number" name="price" class="form-control" placeholder="999" step="0.01" value="{{ old('price') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Duration (days) *</label>
                <input type="number" name="duration_days" class="form-control" placeholder="7 or 30" value="{{ old('duration_days') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Meals Per Day *</label>
                <select name="meals_per_day" class="form-control" required>
                    <option value="1">1 meal/day</option>
                    <option value="2" selected>2 meals/day</option>
                    <option value="3">3 meals/day</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Features (one per line)</label>
            <textarea name="features" class="form-control" rows="4" placeholder="Free delivery&#10;Skip any meal&#10;Priority support">{{ old('features') }}</textarea>
            <div style="font-size:11px;color:var(--muted);margin-top:6px">Enter each feature on a new line</div>
        </div>
        <div style="display:flex;gap:24px;margin-bottom:20px">
            <div class="form-check">
                <input type="checkbox" name="is_active" id="is_active" checked>
                <label for="is_active">Active</label>
            </div>
            <div class="form-check">
                <input type="checkbox" name="is_popular" id="is_popular">
                <label for="is_popular">Mark as Popular</label>
            </div>
        </div>
        <div style="display:flex;gap:12px">
            <a href="{{ route('admin.plans') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
            <button type="submit" class="btn btn-primary ms-auto"><i class="fas fa-save"></i> Create Plan</button>
        </div>
    </form>
</div>
</div>
@endsection
