@extends('layouts.app')

@section('title', 'Edit Issue')
@section('kicker', 'Update work')
@section('page-title', 'Edit Issue')
@section('page-subtitle', 'Adjust status, priority, due date, and description as the work evolves.')

@section('content')
    <div class="surface p-4">
        @include('partials._errors')

        <form action="{{ route('issues.update', $issue) }}" method="POST">
            @csrf
            @method('PUT')
            @include('issues._form')
            <button type="submit" class="btn btn-primary btn-icon">
                <i class="bi bi-save"></i>
                Save Changes
            </button>
        </form>
    </div>
@endsection
