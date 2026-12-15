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
            <div class="action-btn">
                <button type="button" id="open-add-task-modal">
                    Add Task
                </button>
                <button type="button" id="open-bulk-tasks">
                    Add Multiple Tasks
                </button>
            </div>
        </div>
        <section id="bulk-task-section" class="bulk-task-section" hidden>
            <div class="bulk-task-modal">
                <div class="bulk-task-header">
                    <div>
                        <h2>Add Multiple Tasks</h2>
                        <p>Create multiple tasks for this project at once.</p>
                    </div>
                    <button type="button" id="close-bulk-tasks" aria-label="Close">
                        &times;
                    </button>
                </div>

                <form id="bulk-task-form" action="{{ route('projects.tasks.bulk.store', $project) }}" method="POST">
                    @csrf

                    <div id="bulk-task-rows"></div>

                    <button type="button" id="add-another-task">
                        + Add Another Task
                    </button>

                    <div class="bulk-task-actions">
                        <button type="button" id="cancel-bulk-tasks">
                            Cancel
                        </button>

                        <button type="submit">
                            Create All Tasks
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <template id="bulk-task-row-template">
            <div class="bulk-task-row">
                <div class="form-group">
                    <label>Task Title *</label>
                    <input type="text" name="tasks[__INDEX__][title]">
                    <small class="error-message"></small>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="tasks[__INDEX__][description]"></textarea>
                    @error('description')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Status *</label>
                    <select name="tasks[__INDEX__][status]" required>
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                    </select>
                    @error('status')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Budget</label>
                    <input type="number" name="tasks[__INDEX__][budget]" min="0" step="0.01">
                    @error('budget')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <button type="button" class="remove-task-row">
                    Remove
                </button>
            </div>
        </template>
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

        <section class="pending-tasks-section">
            <div class="section-header">
                <h2>
                    Pending Tasks ({{ $project->tasks->count() }})
                </h2>
            </div>
            <div class="pending-tasks-grid">
                @forelse ($project->tasks as $task)
                    <div class="pending-task-card">
                        <h3>{{ $task->title }}</h3>

                        <p>
                            {{ $task->description ?? 'No description available' }}
                        </p>
                        <span>{{ ucfirst($task->status) }}</span>

                        <p>{{ $task->comments_count }} Total Comments</p>

                        <h4>Recent Comments {{ $task->comments->count() }}</h4>

                        @forelse ($task->comments as $comment)
                            <div class="recent-comment-item">
                                <p>{{ $comment->comment }}</p>
                                <small>{{ $comment->created_at->format('d-m-Y h:i A') }}</small>
                            </div>
                        @empty
                            <p>No recent comments available.</p>
                        @endforelse

                        @if($task->recent_comments_count > 2)
                            <button type="button" class="task-details-btn"
                                data-task-id="{{ $task->id }}">+{{ $task->recent_comments_count - 2 }} more
                                comments</button>
                        @endif
                    </div>
                @empty
                    <p>No pending tasks available</p>
                @endforelse

            </div>
        </section>

        <div class="details-body">
            <table id="tasks-table" class="display" data-project-id="{{ $project->id }}">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Budget</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions / Comments</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <div id="task-drawer-overlay" class="task-drawer-overlay"></div>
    <div id="add-task-modal-overlay" class="add-task-modal-overlay">
        <div class="add-task-modal">
            <div class="add-task-modal-header">
                <h2>Add New Task</h2>
                <button type="button" id="close-add-task-modal">&times;</button>
            </div>

            <form id="add-task-form" action="{{ route('projects.tasks.store', $project) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="task-title">Task Title *</label>
                    <input type="text" id="task-title" name="title" value="{{ old('title') }}">
                    <small id="task-title-error" class="error-message"></small>
                    @error('title')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="task-description">Description</label>
                    <textarea id="task-description" name="description">{{ old('description') }}</textarea>
                    @error('description')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="task-status">Status *</label>
                    <select id="task-status" name="status">
                        <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>Pending
                        </option>
                        <option value="in_progress" {{ old('status') === 'in_progresss' ? 'selected' : '' }}>In Progress
                        </option>
                        <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="task-budget">Budget</label>
                    <input type="number" id="task-budget" name="budget" min="0" step="0.01" value="{{ old('budget') }}">
                    @error('budget')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="add-task-modal-actions">
                    <button type="button" id="cancel-add-task">Cancel</button>
                    <button type="submit">Create Task</button>
                </div>
            </form>
        </div>
    </div>
    <aside id="task-drawer" class="task-drawer">
        <div class="task-drawer-header">
            <h2>
                Task Details
            </h2>
            <button type="button" id="close-task-drawer" class="close-task-drawer">&times;</button>
        </div>
        <div class="task-drawer-content">
            <div id="task-details-content">
                <p class="task-drawer-placeholder">Select a task to view its details</p>
            </div>
            <div class="task-comments-section">
                <h3 id="task-comments-heading">Activity & Comments (0)</h3>
                <div id="task-comments-list"></div>
            </div>
        </div>
    </aside>

@endsection

@push('scripts')
    @vite([
        'resources/js/task-datatables.js',
        'resources/js/task-drawer.js',
        'resources/js/task-model.js',
        'resources/js/bulk-task.js'
    ])
@endpush