@extends('layouts.app')

@section('title', 'Project Details Page')

<style>
</style>


@section('content')

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @include('projects.partials.project-details')
    <div>
        @include('projects.partials.task-actions')
        @include('projects.partials.bulk-task-modal')
        @include('projects.partials.task-filters')
        @include('projects.partials.pending-tasks')
        @include('projects.partials.task-datatable')
    </div>
    <div id="add-task-modal-overlay" class="add-task-modal-overlay">
        @include('projects.partials.add-task-modal')
    </div>
    @include('projects.partials.task-drawer')
    @include('projects.partials.edit-task-modal')
    @include('projects.partials.delete-task-modal')

@endsection

@push('scripts')
    @vite([
        'resources/js/task-datatables.js',
        'resources/js/task-drawer.js',
        'resources/js/task-model.js',
        'resources/js/bulk-task.js',
        'resources/js/edit-task.js',
        'resources/js/delete-task.js'
    ])
@endpush