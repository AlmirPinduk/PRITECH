@extends('layouts.app')

@section('title', 'Projects')
@section('kicker', 'Portfolio overview')
@section('page-title', 'Projects')
@section('page-subtitle', 'A clear view of active work, ownership, schedules, and issue volume across the team.')

@section('page-actions')
    @auth
        <a href="{{ route('projects.create') }}" class="btn btn-primary btn-icon">
            <i class="bi bi-plus-lg"></i>
            New Project
        </a>
    @else
        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-icon">
            <i class="bi bi-box-arrow-in-right"></i>
            Login to create
        </a>
    @endauth
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="surface metric-card">
                <div class="metric-label">Total projects</div>
                <div class="metric-value">{{ $projects->total() }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="surface metric-card teal">
                <div class="metric-label">Issues on this page</div>
                <div class="metric-value">{{ $projects->getCollection()->sum('issues_count') }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="surface metric-card amber">
                <div class="metric-label">Visible owners</div>
                <div class="metric-value">{{ $projects->getCollection()->pluck('owner_id')->filter()->unique()->count() }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        @forelse ($projects as $project)
            <div class="col-lg-6">
                <article class="surface project-card">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <a href="{{ route('projects.show', $project) }}" class="project-title fs-5">{{ $project->name }}</a>
                            <div class="text-muted small mt-1">
                                <i class="bi bi-person-circle me-1"></i>
                                {{ $project->owner?->name ?? 'Unassigned' }}
                            </div>
                        </div>
                        <span class="chip">
                            <i class="bi bi-list-check"></i>
                            {{ $project->issues_count }} issues
                        </span>
                    </div>

                    <p class="text-muted mb-3">{{ \Illuminate\Support\Str::limit($project->description, 150) }}</p>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="chip">
                            <i class="bi bi-calendar-event"></i>
                            Start {{ $project->start_date?->format('M d, Y') ?? 'Not set' }}
                        </span>
                        <span class="chip">
                            <i class="bi bi-flag"></i>
                            Deadline {{ $project->deadline?->format('M d, Y') ?? 'Not set' }}
                        </span>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-primary btn-icon">
                            <i class="bi bi-eye"></i>
                            Open
                        </a>
                        @can('update', $project)
                            <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-secondary btn-icon">
                                <i class="bi bi-pencil"></i>
                                Edit
                            </a>
                        @endcan
                        @can('delete', $project)
                            <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this project?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger btn-icon" type="submit">
                                    <i class="bi bi-trash"></i>
                                    Delete
                                </button>
                            </form>
                        @endcan
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="surface empty-state">
                    <i class="bi bi-kanban fs-1 d-block mb-2"></i>
                    No projects yet.
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $projects->links() }}</div>
@endsection
