<div id="edit-task-modal-overlay" class="edit-task-modal-overlay">
    <div class="edit-task-modal">
        <div class="edit-task-modal-header">
            <h2>Edit Task</h2>
            <button type="button" id="close-edit-task-modal">&times;</button>
        </div>

        <form id="edit-task-form" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="edit-task-title">Title</label>
                <input type="text" id="edit-task-title" name="title">
                <small id="edit-task-title-error" class="error-message"></small>
            </div>
            <div class="form-group">
                <label for="edit-task-description">Description</label>
                <textarea id="edit-task-description" name="description"></textarea>
                @error('description')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="edit-task-status">Status</label>
                <select id="edit-task-status" name="status" required>
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
                @error('status')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="edit-task-budget">Budget</label>
                <input type="number" id="edit-task-budget" name="budget" min="0" step="0.01">
                @error('budget')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="edit-task-modal-actions">
                <button type="button" id="cancel-edit-task">Cancel</button>
                <button type="submit">Update Task</button>
            </div>
        </form>
    </div>
</div>
