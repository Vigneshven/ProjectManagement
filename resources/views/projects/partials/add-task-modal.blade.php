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