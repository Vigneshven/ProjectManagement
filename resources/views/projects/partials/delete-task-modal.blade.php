<div id="delete-task-modal-overlay" class="delete-task-modal-overlay">
    <div class="delete-task-modal">
        <div class="delete-task-modal-header">
            <h2>Delete Task</h2>
            <button type="button" id="close-delete-task-modal">&times;</button>
        </div>
        <p>
            Are you sure you want to delete
            <strong id="delete-task-title"></strong>?
        </p>
        <form id="delete-task-form" method="POST">
            @csrf
            @method('DELETE')
            <div class="delete-task-modal-actions">
                <button type="button" id="cancel-delete-task">Cancel</button>
                <button type="submit">Delete Task</button>
            </div>
        </form>
    </div>
</div>