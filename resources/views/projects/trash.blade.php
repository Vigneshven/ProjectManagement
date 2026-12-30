@extends('layouts.app')

@section('title', 'Deleted Projects')

@section('content')
    <div class="project-container">
        <div class="header">
            <div>
                <h1>Deleted Projects</h1>
                <p>Restore deleted projects or permanently remove them.</p>
            </div>

            <a href="{{ route('projects.index') }}" class="btn-create">
                Back to Projects
            </a>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-card">
            <div class="table-layout">
                <table id="trash-projects-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Project</th>
                            <th>Status</th>
                            <th>Deleted At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <td>{{ $project->id }}</td>
                                <td>{{ $project->name }}</td>
                                <td>
                                    <x-project-status :status="$project->status" />
                                </td>
                                <td>{{ $project->deleted_at }}</td>
                                <td class="actions-btn">
                                    <form action="{{ route('projects.restore', $project->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        <button type="submit" class="restore-btn">Restore</button>
                                    </form>

                                    @can('admin-access')
                                        <form action="{{ route('projects.force-delete', $project->id) }}" method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Permanently delete this project? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete-permant-btn">Permanently Delete</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/trash-datatables.js')
@endpush