@extends('layouts.app')

@section('title', $issue->title)
@section('kicker', 'Issue detail')
@section('page-title', $issue->title)
@section('page-subtitle', $issue->description ?: 'Review tags, comments, assigned members, and priority in one place.')

@section('page-actions')
    <a href="{{ route('issues.edit', $issue) }}" class="btn btn-outline-secondary btn-icon">
        <i class="bi bi-pencil"></i>
        Edit
    </a>
    <form action="{{ route('issues.destroy', $issue) }}" method="POST" onsubmit="return confirm('Delete this issue?');">
        @csrf
        @method('DELETE')
        <button class="btn btn-outline-danger btn-icon" type="submit">
            <i class="bi bi-trash"></i>
            Delete
        </button>
    </form>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="surface metric-card">
                <div class="metric-label">Project</div>
                <a href="{{ route('projects.show', $issue->project) }}" class="fw-bold text-decoration-none">{{ $issue->project->name }}</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="surface metric-card teal">
                <div class="metric-label">Status</div>
                <span class="chip chip-{{ $issue->status === 'in_progress' ? 'progress' : $issue->status }} mt-2">
                    {{ str_replace('_', ' ', $issue->status) }}
                </span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="surface metric-card amber">
                <div class="metric-label">Priority</div>
                <span class="chip chip-{{ $issue->priority }} mt-2">{{ $issue->priority }}</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="surface metric-card">
                <div class="metric-label">Due date</div>
                <div class="fw-bold mt-1">{{ $issue->due_date?->format('M d, Y') ?? 'Not set' }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <section class="surface p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Tags</h2>
                    <button type="button" class="btn btn-sm btn-outline-primary btn-icon" data-bs-toggle="modal" data-bs-target="#tagModal">
                        <i class="bi bi-plus-lg"></i>
                        Attach Tag
                    </button>
                </div>
                <div id="issue-tags" data-issue-id="{{ $issue->id }}">
                    @foreach ($issue->tags as $tag)
                        <span class="badge me-1 mb-1" style="background-color: {{ $tag->color ?? '#6c757d' }}">
                            {{ $tag->name }}
                            <a href="#" class="text-white text-decoration-none ms-1 detach-tag" data-tag-id="{{ $tag->id }}">&times;</a>
                        </span>
                    @endforeach
                </div>
            </section>

            <section class="surface p-4">
                <h2 class="h5 mb-3">Comments</h2>

                <form id="comment-form" class="mb-4">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <input type="text" name="author_name" class="form-control" placeholder="Your name" required>
                            <div class="invalid-feedback d-block" data-error-for="author_name"></div>
                        </div>
                        <div class="col-md-8">
                            <textarea name="body" class="form-control" rows="2" placeholder="Write a useful update..." required></textarea>
                            <div class="invalid-feedback d-block" data-error-for="body"></div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm btn-icon mt-2">
                        <i class="bi bi-send"></i>
                        Add Comment
                    </button>
                </form>

                <div id="comments-list" data-issue-id="{{ $issue->id }}"></div>
                <button id="load-more-comments" type="button" class="btn btn-sm btn-outline-secondary d-none">Load more</button>
            </section>
        </div>

        <div class="col-lg-4">
            <section class="surface p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Members</h2>
                    <button type="button" class="btn btn-sm btn-outline-primary btn-icon" data-bs-toggle="modal" data-bs-target="#memberModal">
                        <i class="bi bi-person-plus"></i>
                        Assign
                    </button>
                </div>
                <ul id="issue-members" class="list-unstyled mb-0" data-issue-id="{{ $issue->id }}">
                    @forelse ($issue->members as $member)
                        <li class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <span><i class="bi bi-person-circle me-2 text-muted"></i>{{ $member->name }}</span>
                            <a href="#" class="text-danger text-decoration-none detach-member" data-user-id="{{ $member->id }}">&times;</a>
                        </li>
                    @empty
                        <li class="text-muted">No assigned members yet.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>

    <div class="modal fade" id="tagModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Attach a Tag</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted">Choose an existing tag:</p>
                    <div id="existing-tags-list" class="mb-3">
                        @foreach ($allTags as $tag)
                            <button type="button" class="btn btn-sm btn-outline-secondary mb-1 attach-tag-btn" data-tag-id="{{ $tag->id }}">
                                {{ $tag->name }}
                            </button>
                        @endforeach
                    </div>
                    <hr>
                    <p class="small text-muted">Or create a new one:</p>
                    <form id="new-tag-form" class="row g-2">
                        <div class="col-7">
                            <input type="text" name="name" class="form-control form-control-sm" placeholder="Tag name" required>
                        </div>
                        <div class="col-3">
                            <input type="color" name="color" class="form-control form-control-sm" value="#2563eb">
                        </div>
                        <div class="col-2">
                            <button type="submit" class="btn btn-sm btn-primary w-100">Add</button>
                        </div>
                    </form>
                    <div class="invalid-feedback d-block" data-error-for="tag_name"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="memberModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Assign a Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <select id="member-select" class="form-select">
                        <option value="">Select a user</option>
                        @foreach (\App\Models\User::orderBy('name')->get() as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                    <button type="button" id="assign-member-btn" class="btn btn-primary btn-sm btn-icon mt-3">
                        <i class="bi bi-person-plus"></i>
                        Assign
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/issue-show.js') }}"></script>
@endsection
