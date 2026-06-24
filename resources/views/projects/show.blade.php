@extends('layouts.app')

@section('title', $project->name)
@section('kicker', 'Project workspace')
@section('page-title', $project->name)
@section('page-subtitle', $project->description ?: 'Project details, ownership, and issue progress in one place.')

@section('page-actions')
    @can('update', $project)
        <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-secondary btn-icon">
            <i class="bi bi-pencil"></i>
            Edit Project
        </a>
    @endcan
    <a href="{{ route('issues.create', ['project_id' => $project->id]) }}" class="btn btn-primary btn-icon">
        <i class="bi bi-plus-lg"></i>
        New Issue
    </a>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="surface metric-card">
                <div class="metric-label">Owner</div>
                <div class="fs-5 fw-bold mt-1">{{ $project->owner?->name ?? 'Unassigned' }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="surface metric-card teal">
                <div class="metric-label">Issues</div>
                <div class="metric-value">{{ $project->issues->count() }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="surface metric-card amber">
                <div class="metric-label">Timeline</div>
                <div class="fw-bold mt-1">
                    {{ $project->start_date?->format('M d, Y') ?? 'No start' }}
                    <span class="text-muted">to</span>
                    {{ $project->deadline?->format('M d, Y') ?? 'No deadline' }}
                </div>
            </div>
        </div>
    </div>

    <div class="surface table-card">
        <div class="table-responsive">
            <table class="table app-table table-hover">
                <thead>
                    <tr>
                        <th>Issue</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Tags</th>
                        <th>Comments</th>
                        <th>Due</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($project->issues as $issue)
                        <tr>
                            <td>
                                <a href="{{ route('issues.show', $issue) }}" class="fw-bold text-decoration-none">{{ $issue->title }}</a>
                            </td>
                            <td>
                                <span class="chip chip-{{ $issue->status === 'in_progress' ? 'progress' : $issue->status }}">
                                    {{ str_replace('_', ' ', $issue->status) }}
                                </span>
                            </td>
                            <td><span class="chip chip-{{ $issue->priority }}">{{ $issue->priority }}</span></td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach ($issue->tags as $tag)
                                        <span class="badge bg-secondary">{{ $tag->name }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td>{{ $issue->comments_count }}</td>
                            <td>{{ $issue->due_date?->format('M d, Y') ?? 'Not set' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">No issues yet for this project.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
