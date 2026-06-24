@extends('layouts.app')

@section('title', 'Login')
@section('kicker', 'Owner access')
@section('page-title', 'Welcome back')
@section('page-subtitle', 'Sign in to create projects and manage the work you own.')

@section('content')
    <div class="auth-panel surface p-4">
        <h2 class="h4 fw-bold mb-1">Login</h2>
        <p class="text-muted mb-4">Use a demo owner account to review authorization.</p>

        @include('partials._errors')

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn btn-primary btn-icon w-100 justify-content-center">
                <i class="bi bi-box-arrow-in-right"></i>
                Login
            </button>
        </form>

        <div class="mt-4 p-3 bg-light border rounded-3 small">
            <div class="fw-bold mb-1">Demo users</div>
            <div>admin@example.com / password</div>
            <div>alice@example.com / password</div>
            <div>bob@example.com / password</div>
        </div>
    </div>
@endsection
