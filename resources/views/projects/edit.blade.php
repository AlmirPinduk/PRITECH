@extends('layouts.app')

@section('title', 'Edit Project')
@section('kicker', 'Project settings')
@section('page-title', 'Edit Project')
@section('page-subtitle', 'Refine the project details, timeline, and description.')

@section('content')
    <div class="surface p-4">
        @include('partials._errors')

        <form action="{{ route('projects.update', $project) }}" method="POST">
            @csrf
            @method('PUT')
            @include('projects._form')
            <button type="submit" class="btn btn-primary btn-icon">
                <i class="bi bi-save"></i>
                Save Changes
            </button>
        </form>
    </div>
@endsection
