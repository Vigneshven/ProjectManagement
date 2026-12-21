<div id="task-drawer-overlay" class="task-drawer-overlay"></div>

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
            <p id="typing-indicator"></p>
            <form id="task-comment-form" data-user-name="{{auth()->user()->name}}" data-user-id="{{auth()->id()}}">
                <textarea name="comment" id="task-comment-input" placeholder="Write a comment" required>
                </textarea>
                <button type="submit" id="submit-task-comment" class="task-comment-btn">Add Comment</button>
                <p id="task-comment-error"></p>
            </form>
        </div>
    </div>
</aside>