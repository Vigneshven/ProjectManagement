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