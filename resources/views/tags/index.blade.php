@extends('layouts.app')

@section('title', 'Tags')
@section('kicker', 'Classification')
@section('page-title', 'Tags')
@section('page-subtitle', 'Keep work organized with reusable labels for teams, features, urgency, and disciplines.')

@section('content')
    <div class="surface filter-panel mb-4">
        @include('partials._errors')

        <form action="{{ route('tags.store') }}" method="POST" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-5">
                <label class="form-label small fw-bold text-muted">Tag name</label>
                <input type="text" name="name" class="form-control" placeholder="Example: backend" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Color</label>
                <input type="color" name="color" class="form-control" value="#2563eb">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary btn-icon w-100">
                    <i class="bi bi-plus-lg"></i>
                    Add Tag
                </button>
            </div>
        </form>
    </div>

    <div class="surface table-card">
        <div class="table-responsive">
            <table class="table app-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Color</th>
                        <th>Issues</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tags as $tag)
                        <tr>
                            <td class="fw-bold">{{ $tag->name }}</td>
                            <td><span class="badge" style="background-color: {{ $tag->color ?? '#6c757d' }}">{{ $tag->color }}</span></td>
                            <td>
                                <span class="chip">
                                    <i class="bi bi-list-check"></i>
                                    {{ $tag->issues_count }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $tags->links() }}</div>
@endsection
