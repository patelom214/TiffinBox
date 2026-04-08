@extends('layouts.auth')
@section('title','Login')
@section('content')
<div class="auth-card">
    <div class="auth-title">Welcome Back! 👋</div>
    <div class="auth-sub">Sign in to your TiffinBox account</div>

    @if($errors->any())
    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i>{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Email Address</label>
            <div class="input-wrap">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
        </div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px">
            <div style="display:flex;align-items:center;gap:8px">
                <input type="checkbox" name="remember" id="remember" style="accent-color:#f97316;width:16px;height:16px">
                <label for="remember" style="font-size:13px;color:#94a3b8;cursor:pointer">Remember me</label>
            </div>
            <a href="{{ route('password.request') }}" style="font-size:13px;color:#f97316;text-decoration:none;font-weight:600">Forgot password?</a>
        </div>
        <button type="submit" class="btn-submit"><i class="fas fa-sign-in-alt"></i> &nbsp;Sign In</button>
    </form>
</div>
<div class="auth-footer">Don't have an account? <a href="{{ route('register') }}">Create one free</a></div>
@endsection
