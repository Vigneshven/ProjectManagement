@extends('layouts.app')

@section('title', 'Project Page')

@section('content')

    <div class="project-container">
        <div class="header">
            <div>
                <h1>All Projects</h1>
                <x-project-card class="mb-3">
                    <p>Manage your project by Edit and View</p>
                    @canany(['admin-access', 'view-projects'])
                        <p><span style="font-weight: bold;">Note:</span>You have access to the project workspace</p>
                    @else
                        <p><span style="font-weight: bold;">Note:</span>You don't have access to the project workspace</p>
                    @endcanany
                </x-project-card>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('projects.trash') }}" class="btn-create">
                    View Trash
                </a>

                <a href="{{ route('projects.create') }}" class="btn-create">
                    Create Project
                </a>
            </div>
        </div>
        @if (session('success'))
            <x-flash-message :message="session('success')" />
        @endif
        <div class="search-filters">
            <div class="form-group">
                <label for="name-search">Search by Project Name</label>
                <input type="text" id="name-search" placeholder="Enter your project name" />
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
                <label for="task-filter">Task Availability</label>
                <select id="task-filter">
                    <option value="">All Projects</option>
                    <option value="has_tasks">Projects with Tasks</option>
                    <option value="has_no_tasks">Projects Without Tasks</option>
                    <option value="has_pending_tasks">Projects with Pending Tasks</option>
                    <option value="has_no_pending_tasks">Projects Without Pending Tasks</option>
                </select>
            </div>
            <div class="form-group">
                <label for="start-date">Start Date</label>
                <input type="date" id="start-date">
            </div>

            <div class="form-group">
                <label for="end-date">End Date</label>
                <input type="date" id="end-date">
            </div>
            <div class="filter-actions">
                <button type="button" id="search-button">Search</button>
                <button type="button" id="reset-button">Reset</button>
            </div>
        </div>
        <div class="table-card">
            <div class="table-layout">
                <table id="projects-table">
                    <thead>
                        <tr>
                            <th rowspan="2">ID</th>
                            <th rowspan="2">Project</th>
                            <th rowspan="2">Project Budget</th>
                            <th rowspan="2">Description</th>
                            <th rowspan="2">Status</th>
                            <th rowspan="2">Git Commits</th>
                            <th rowspan="2">Start Date</th>
                            <th rowspan="2">End Date</th>
                            <th rowspan="2">Has Task</th>
                            <th rowspan="2">Has Pending Task</th>
                            <th rowspan="2">Has Completed Task</th>

                            <th colspan="3">Task Counts</th>
                            <th colspan="3">Task Budgets</th>
                            <th colspan="3">Average Budgets</th>
                            <th colspan="3">Minimum Budgets</th>
                            <th colspan="3">Maximum Budgets</th>

                            <th rowspan="2">Actions</th>
                        </tr>

                        <tr>
                            <th>Total Tasks</th>
                            <th>Pending Tasks</th>
                            <th>Completed Tasks</th>

                            <th>Total Budget</th>
                            <th>Pending Budget</th>
                            <th>Completed Budget</th>

                            <th>Average Budget</th>
                            <th>Pending Average</th>
                            <th>Completed Average</th>

                            <th>Minimum Budget</th>
                            <th>Pending Minimum</th>
                            <th>Completed Minimum</th>

                            <th>Maximum Budget</th>
                            <th>Pending Maximum</th>
                            <th>Completed Maximum</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            @can('view-projects')
                <a href="{{ route('projects.export') }}" class="export-button">
                    Export All Projects CSV
                </a>
            @endcan
            @can('admin-access')
                <a href="{{ route('admin.projects.export') }}" class="export-button">
                    Export All Projects Excel
                </a>
            @endcan
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/project-datatables.js')
@endpush