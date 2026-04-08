@extends('layouts.auth')
@section('title','Reset Password')
@section('content')
<div class="auth-card">
    <div class="auth-title">Create New Password 🔓</div>
    <div class="auth-sub">Enter your new password below</div>

    @if($errors->any())
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
    </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group">
            <label class="form-label">Email Address</label>
            <div class="input-wrap">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" name="email" class="form-control" placeholder="your@email.com" value="{{ old('email') }}" required>
            </div>
            @error('email')
            <small style="color:#ef4444;font-size:12px">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">New Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            @error('password')
            <small style="color:#ef4444;font-size:12px">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Confirm Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
            </div>
            @error('password_confirmation')
            <small style="color:#ef4444;font-size:12px">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn-submit"><i class="fas fa-check-circle"></i> &nbsp;Reset Password</button>
    </form>
</div>
<div class="auth-footer">
    <a href="{{ route('login') }}"><i class="fas fa-arrow-left"></i> Back to Login</a>
</div>
@endsection
