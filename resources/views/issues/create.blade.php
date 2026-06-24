@extends('layouts.app')

@section('title', 'New Issue')
@section('kicker', 'Capture work')
@section('page-title', 'New Issue')
@section('page-subtitle', 'Turn a task, bug, or request into a trackable issue with priority and ownership context.')

@section('content')
    <div class="surface p-4">
        @include('partials._errors')

        <form action="{{ route('issues.store') }}" method="POST">
            @csrf
            @include('issues._form', ['selectedProjectId' => $selectedProjectId])
            <button type="submit" class="btn btn-primary btn-icon">
                <i class="bi bi-check2-circle"></i>
                Create Issue
            </button>
        </form>
    </div>
@endsection
