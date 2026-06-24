@extends('layouts.app')

@section('title', 'Users')
@section('kicker', 'Administration')
@section('page-title', 'User Management')
@section('page-subtitle', 'Control roles, access status, ownership permissions, and account passwords from one admin table.')

@section('content')
    @include('partials._errors')

    <form method="GET" class="surface filter-panel mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Role</label>
                <select name="role" class="form-select" onchange="this.form.submit()">
                    <option value="">All roles</option>
                    @foreach (\App\Models\User::ROLES as $role)
                        <option value="{{ $role }}" {{ request('role') === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Status</label>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Search</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Name or email">
                </div>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100 btn-icon" type="submit">
                    <i class="bi bi-funnel"></i>
                    Filter
                </button>
            </div>
        </div>
    </form>

    <div class="surface table-card">
        <div class="table-responsive">
            <table class="table app-table table-hover">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Projects</th>
                        <th>Assigned issues</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $user->name }}</div>
                                <div class="small text-muted">{{ $user->email }}</div>
                            </td>
                            <td><span class="chip">{{ ucfirst($user->role) }}</span></td>
                            <td>
                                <span class="chip {{ $user->is_active ? 'chip-closed' : 'chip-high' }}">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $user->projects_count }}</td>
                            <td>{{ $user->assigned_issues_count }}</td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-secondary btn-icon">
                                    <i class="bi bi-pencil"></i>
                                    Manage
                                </a>
                                @unless (auth()->user()->is($user))
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this user?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-icon">
                                            <i class="bi bi-trash"></i>
                                            Delete
                                        </button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">No users found.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection
