<div class="surface table-card">
    <div class="table-responsive">
        <table class="table app-table table-hover">
            <thead>
                <tr>
                    <th>Issue</th>
                    <th>Project</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Tags</th>
                    <th>Comments</th>
                    <th>Due</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($issues as $issue)
                    <tr>
                        <td>
                            <a href="{{ route('issues.show', $issue) }}" class="fw-bold text-decoration-none">{{ $issue->title }}</a>
                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit($issue->description, 70) }}</div>
                        </td>
                        <td><a href="{{ route('projects.show', $issue->project) }}" class="text-muted text-decoration-none">{{ $issue->project->name }}</a></td>
                        <td>
                            <span class="chip chip-{{ $issue->status === 'in_progress' ? 'progress' : $issue->status }}">
                                {{ str_replace('_', ' ', $issue->status) }}
                            </span>
                        </td>
                        <td><span class="chip chip-{{ $issue->priority }}">{{ $issue->priority }}</span></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach ($issue->tags as $tag)
                                    <span class="badge" style="background-color: {{ $tag->color ?? '#6c757d' }}">{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td>
                            <span class="chip">
                                <i class="bi bi-chat-left-text"></i>
                                {{ $issue->comments_count }}
                            </span>
                        </td>
                        <td>{{ $issue->due_date?->format('M d, Y') ?? 'Not set' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">No issues match these filters.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $issues->links() }}</div>
