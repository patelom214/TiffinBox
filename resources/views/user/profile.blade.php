@extends('layouts.app')
@section('title','My Profile')
@section('page-title','My Profile')
@section('content')
<div style="max-width:600px;margin:0 auto">
    <div class="card">
        <div style="display:flex;align-items:center;gap:18px;margin-bottom:28px;padding-bottom:20px;border-bottom:1px solid var(--border)">
            @if($user->profile_image)
                <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Profile" style="width:64px;height:64px;border-radius:50%;object-fit:cover;">
            @else
                <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,var(--primary),#fb923c);display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:800;color:#fff;">{{ strtoupper(substr($user->name,0,1)) }}</div>
            @endif
            <div>
                <div style="font-size:20px;font-weight:800">{{ $user->name }}</div>
                <div style="font-size:13px;color:var(--muted)">{{ $user->email }}</div>
                <span class="badge badge-active" style="margin-top:6px">{{ ucfirst($user->role) }}</span>
            </div>
            <div style="margin-left:auto;text-align:right">
                <div style="font-size:22px;font-weight:800;color:var(--success)">₹{{ number_format($user->wallet_balance,2) }}</div>
                <div style="font-size:12px;color:var(--muted)">Wallet Balance</div>
            </div>
        </div>

        <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label">Profile Image</label>
                <input type="file" name="profile_image" class="form-control" accept="image/*">
            </div>
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name',$user->name) }}" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Email (read-only)</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled style="opacity:.6">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone',$user->phone) }}" placeholder="9876543210">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Default Delivery Address</label>
                <textarea name="address" class="form-control" rows="3" placeholder="Your address...">{{ old('address',$user->address) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Profile</button>
        </form>
    </div>
</div>
@endsection
