@extends('layouts.app')

@section('title', 'Project Details Page')

<style>
</style>


@section('content')

    <div class="details-card">
        <div class="details-header">
            <h1 class="details-title">Project Details</h1>
            <h3 class="detail-status">STATUS :
                {{ str_replace('In-progress', 'In-Progress', ucwords(str_replace('_', '-', $project->status))) }}
            </h3>
        </div>

        <div class="details-body">
            <div class="detail-item">
                <span class="detail-label">Project Name</span>
                <p class="detail-value">{{ $project->name }}</p>
            </div>

            <div class="detail-item">
                <span class="detail-label">Project Description</span>
                <p class="detail-value">{{ $project->description }}</p>
            </div>

            <div class="detail-row">
                <div class="detail-item">
                    <span class="detail-label">Project Start Date</span>
                    <p class="detail-value">{{ $project->start_date }}</p>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Project End Date</span>
                    <p class="detail-value">{{ $project->end_date }}</p>
                </div>

            </div>
            <div class="details-footer"><a href="{{ route('projects.index') }}" class="btn-back">Back To Projects</a></div>

        </div>
    </div>
    <div>
        <div class="details-header">
            <h1 class="details-title">Project Tasks</h1>
        </div>
        <div class="search-filters">
            <div class="form-group">
                <label for="title-search">Search by Project title</label>
                <input type="text" id="title-search" placeholder="Enter your project title" />
            </div>
            <div class="form-group">
                <label for="description-search">Search by Project Description</label>
                <input type="text" id="description-search" placeholder="Enter your project description" />
            </div>
            <div class="form-group">
                <label for="status-search">Filter by Status</label>
                <select id="status-search">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="in_progress">In-Progress</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
            <div class="form-group">
                <label for="created-date">Created At</label>
                <input type="date" id="created-date">
            </div>
            <div class="filter-actions">
                <button type="button" id="search-button">Search</button>
                <button type="button" id="reset-button">Reset</button>
            </div>
        </div>

        <div class="details-body">
            <table id="tasks-table" class="display" data-project-id="{{ $project->id }}">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions / Comments</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

@endsection

@push('scripts')
    @vite('resources/js/task-datatables.js')
@endpush