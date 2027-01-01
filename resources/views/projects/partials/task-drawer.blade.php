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
        <div id="task-github-section" class="task-github-section" hidden>
            <h3>GitHub Development</h3>

            <div id="task-github-branch">
                <p>No branch linked yet.</p>
            </div>

            <button type="button" id="create-github-branch">
                <i class="fa-solid fa-code-branch"></i>
                Create GitHub Branch
            </button>

            <button type="button" id="link-github-branch">
                <i class="fa-solid fa-link"></i>
                Link Existing Branch
            </button>

            <div id="link-github-branch-container" hidden>
                <label for="existing-github-branch">Select Existing Branch</label>

                <select id="existing-github-branch">
                    <option value="">Choose a branch</option>
                </select>

                <button type="button" id="confirm-link-github-branch">
                    Link Branch
                </button>
            </div>

            <div id="task-github-commits" class="task-github-commits">
                <h4>Branch Commits</h4>
                <div id="task-github-commits-list">
                    <p>No commits available.</p>
                </div>
            </div>
        </div>
    </div>
</aside>