@extends('layouts.app')

@section('title', 'New Project')
@section('kicker', 'Plan delivery')
@section('page-title', 'New Project')
@section('page-subtitle', 'Create a project workspace with ownership, schedule, and issue tracking ready from day one.')

@section('content')
    <div class="surface p-4">
        @include('partials._errors')

        <form action="{{ route('projects.store') }}" method="POST">
            @csrf
            @include('projects._form')
            <button type="submit" class="btn btn-primary btn-icon">
                <i class="bi bi-check2-circle"></i>
                Create Project
            </button>
        </form>
    </div>
@endsection
