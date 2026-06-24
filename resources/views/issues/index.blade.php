@extends('layouts.app')

@section('title', 'Issues')
@section('kicker', 'Delivery queue')
@section('page-title', 'Issues')
@section('page-subtitle', 'Filter, search, and prioritize the work that needs attention now.')

@section('page-actions')
    <a href="{{ route('issues.create') }}" class="btn btn-primary btn-icon">
        <i class="bi bi-plus-lg"></i>
        New Issue
    </a>
@endsection

@section('content')
    <form method="GET" class="surface filter-panel mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Status</label>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Issue::STATUSES as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ str_replace('_', ' ', $status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Priority</label>
                <select name="priority" class="form-select" onchange="this.form.submit()">
                    <option value="">All priorities</option>
                    @foreach (\App\Models\Issue::PRIORITIES as $priority)
                        <option value="{{ $priority }}" {{ request('priority') === $priority ? 'selected' : '' }}>{{ $priority }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Tag</label>
                <select name="tag" class="form-select" onchange="this.form.submit()">
                    <option value="">All tags</option>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->id }}" {{ (string) request('tag') === (string) $tag->id ? 'selected' : '' }}>{{ $tag->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Search</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" id="issue-search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Title or description">
                </div>
            </div>
        </div>
    </form>

    <div id="issues-table-wrapper">
        @include('issues._table', ['issues' => $issues])
    </div>
@endsection

@section('scripts')
<script>
    (function () {
        const input = document.getElementById('issue-search');
        const wrapper = document.getElementById('issues-table-wrapper');
        let timer = null;

        input.addEventListener('input', function () {
            clearTimeout(timer);
            const value = input.value;
            timer = setTimeout(() => {
                const url = new URL(window.location.href);
                url.searchParams.set('q', value);
                fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(res => res.text())
                    .then(html => {
                        const doc = new DOMParser().parseFromString(html, 'text/html');
                        const newWrapper = doc.getElementById('issues-table-wrapper');
                        if (newWrapper) wrapper.innerHTML = newWrapper.innerHTML;
                        window.history.replaceState(null, '', url.toString());
                    });
            }, 350);
        });
    })();
</script>
@endsection
