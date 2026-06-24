@extends('layouts.app')

@section('title', 'Manage User')
@section('kicker', 'Administration')
@section('page-title', 'Manage User')
@section('page-subtitle', 'Update identity, role, access status, or set a fresh password.')

@section('page-actions')
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-icon">
        <i class="bi bi-arrow-left"></i>
        Back to Users
    </a>
@endsection

@section('content')
    <div class="surface p-4">
        @include('partials._errors')

        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        @foreach (\App\Models\User::ROLES as $role)
                            <option value="{{ $role }}" {{ old('role', $user->role) === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                        @endforeach
                    </select>
                    <div class="form-text">Admin can manage users. Owner can own projects. Member can be assigned to issues.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Access status</label>
                    <select name="is_active" class="form-select" required>
                        <option value="1" {{ old('is_active', (int) $user->is_active) === 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active', (int) $user->is_active) === 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">New password</label>
                    <input type="password" name="password" class="form-control" autocomplete="new-password">
                    <div class="form-text">Leave blank to keep the current password.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirm new password</label>
                    <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-icon mt-4">
                <i class="bi bi-save"></i>
                Save User
            </button>
        </form>
    </div>
@endsection
