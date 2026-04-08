@extends('layouts.auth')
@section('title','Forgot Password')
@section('content')
<div class="auth-card">
    <div class="auth-title">Forgot Your Password? 🔐</div>
    <div class="auth-sub">Enter your email and we'll send you a link to reset it</div>

    @if(session('success'))
    <div class="alert" style="background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);color:#10b981;margin-bottom:18px">
        <i class="fas fa-check-circle"></i>{{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i>{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Email Address</label>
            <div class="input-wrap">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" required autofocus>
            </div>
            @error('email')
            <small style="color:#ef4444;font-size:12px">{{ $message }}</small>
            @enderror
        </div>
        <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> &nbsp;Send Reset Link</button>
    </form>
</div>
<div class="auth-footer">
    <a href="{{ route('login') }}"><i class="fas fa-arrow-left"></i> Back to Login</a>
</div>
@endsection
