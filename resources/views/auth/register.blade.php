@extends('layouts.auth')
@section('title','Register')
@section('content')
<div class="auth-card">
    <div class="auth-title">Create Account 🎉</div>
    <div class="auth-sub">Join TiffinBox and enjoy home-style meals every day</div>

    @if($errors->any())
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Full Name</label>
            <div class="input-wrap">
                <i class="fas fa-user input-icon"></i>
                <input type="text" name="name" class="form-control" placeholder="John Doe" value="{{ old('name') }}" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <div class="input-wrap">
                    <i class="fas fa-phone input-icon"></i>
                    <input type="text" name="phone" class="form-control" placeholder="9876543210" value="{{ old('phone') }}">
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="Min 6 chars" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
                </div>
            </div>
        </div>
        <button type="submit" class="btn-submit"><i class="fas fa-user-plus"></i> &nbsp;Create Account</button>
    </form>
</div>
<div class="auth-footer">Already have an account? <a href="{{ route('login') }}">Sign in</a></div>
@endsection
