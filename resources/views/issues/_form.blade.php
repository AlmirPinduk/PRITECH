<div class="mb-3">
    <label class="form-label">Project</label>
    <select name="project_id" class="form-select @error('project_id') is-invalid @enderror" required>
        <option value="">-- Select a project --</option>
        @foreach ($projects as $project)
            <option value="{{ $project->id }}" {{ (string) old('project_id', $issue->project_id ?? $selectedProjectId ?? '') === (string) $project->id ? 'selected' : '' }}>
                {{ $project->name }}
            </option>
        @endforeach
    </select>
    @error('project_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $issue->title ?? '') }}" required>
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $issue->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (\App\Models\Issue::STATUSES as $status)
                <option value="{{ $status }}" {{ old('status', $issue->status ?? 'open') === $status ? 'selected' : '' }}>{{ str_replace('_', ' ', $status) }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Priority</label>
        <select name="priority" class="form-select @error('priority') is-invalid @enderror">
            @foreach (\App\Models\Issue::PRIORITIES as $priority)
                <option value="{{ $priority }}" {{ old('priority', $issue->priority ?? 'medium') === $priority ? 'selected' : '' }}>{{ $priority }}</option>
            @endforeach
        </select>
        @error('priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Due Date</label>
        <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror"
               value="{{ old('due_date', isset($issue->due_date) ? $issue->due_date->format('Y-m-d') : '') }}">
        @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

@if (!isset($issue))
    <div class="mb-3">
        <label class="form-label">Tags</label>
        <div>
            @foreach ($tags as $tag)
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag-{{ $tag->id }}">
                    <label class="form-check-label" for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
                </div>
            @endforeach
        </div>
        <div class="form-text">You can also attach/detach tags later from the issue detail page.</div>
    </div>
@endif
