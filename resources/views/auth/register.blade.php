@extends('layouts.app')

@section('title', 'Register')
@section('kicker', 'New owner')
@section('page-title', 'Create account')
@section('page-subtitle', 'Register a new project owner account for managing work.')

@section('content')
    <div class="auth-panel surface p-4">
        <h2 class="h4 fw-bold mb-1">Register</h2>
        <p class="text-muted mb-4">Create an account and start owning projects.</p>

        @include('partials._errors')

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary btn-icon w-100 justify-content-center">
                <i class="bi bi-person-plus"></i>
                Create account
            </button>
        </form>
    </div>
@endsection
