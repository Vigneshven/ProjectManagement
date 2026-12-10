@extends('layouts.app')

@section('title', 'Project Page')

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
                                <td>{{ str_replace('In-progress', 'In-Progress', ucwords(str_replace('_', '-', $project->status))) }}
                                </td>
                                <td>{{ $project->start_date}}</td>
                                <td>{{ $project->end_date}}</td>
                                <td class="cell-actions">
                                    <div class="actions-btn">
                                        <a href="{{ route('projects.show', $project->id) }}" class="btn-view">View</a>
                                        <a href="{{ route('projects.edit', $project->id) }}" class="btn-edit">Edit</a>
                                        <form action="{{ route('projects.destroy', $project->id) }}" method="post"
                                            onsubmit="return confirm('Are you sure you want to delete this project?')"
                                            class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit">Delete</button>
                                        </form>
                                    </div>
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