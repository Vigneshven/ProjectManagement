@extends('layouts.app')

@section('title', 'Project Page')

<style>
    .project-container {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
    }

    .table-card {
        background-color: #ffffff;
        border-radius: 10px;
        border: 1px solid pink;
        overflow: hidden;
    }

    .table-layout {
        width: 100%;
        overflow-x: auto;
    }

    .project-table {
        width: 100%;
        text-align: left;
    }

    .project-table th {
        text-transform: uppercase;
        letter-spacing: 1px;
        color: darkred;
        border-bottom: 1px solid gray;
        border-right: 1px solid gray;
        padding: 15px 25px;
    }

    .project-table td {
        padding: 16px 24px;
        border-bottom: 1px solid gray;
        border-right: 1px solid gray;
    }

    .projects-table tbody tr:last-child td {
        border-bottom: none;
    }







    .cell-actions {
        text-align: right;
    }

    .cell-actions a {
        text-decoration: none;
    }

    .btn-view {
        color: #4057af;
        background-color: #eef2ff;
        margin-right: 6px;
    }

    .btn-edit {
        color: #374151;
        background-color: #f3f4f6;
    }
</style>

@section('content')

    <div class="project-container">
        <div class="header">
            <div>
                <h1>All Projects</h1>
                <p>Manage your project by Edit and View</p>
            </div>
            <a href={{ route('projects.create') }}>Create Project</a>
        </div>
        @if (session('success'))
            <p>{{ session('success') }}</p>
        @endif
        <div class="table-card">
            <div class="table-layout">
                <table class="project-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projects as $project)
                            <tr>
                                <td>{{ $project->id }}</td>
                                <td>{{ $project->name }}</td>
                                <td>{{  $project->description }}</td>
                                <td>{{ $project->status}}</td>
                                <td>{{ $project->start_date}}</td>
                                <td>{{ $project->end_date}}</td>
                                <td class="cell-actions">
                                    <a href="{{ route('projects.show', $project->id) }}" class="btn-view">View</a>
                                    <a href="{{ route('projects.edit', $project->id) }}" class="btn-edit">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">No Projects Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection